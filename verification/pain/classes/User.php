<?php
/**
 * User class for managing user accounts
 */
class User {
    private $db;
    
    /**
     * Constructor
     * 
     * @param Database $db Database connection
     */
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Register a new user
     * 
     * @param string $firstName User's first name
     * @param string $lastName User's last name
     * @param string $email User's email
     * @param string $password User's password
     * @param string $phone User's phone (optional)
     * @param string $company User's company (optional)
     * @return array Status and message
     */
    public function register($firstName, $lastName, $email, $password, $phone = null, $company = null) {
        // Check if email already exists
        if ($this->emailExists($email)) {
            return [
                'status' => false,
                'message' => 'Email already exists. Please use a different email or login.'
            ];
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Generate verification token
        $verificationToken = bin2hex(random_bytes(32));
        
        // Prepare SQL
        $sql = "INSERT INTO users (first_name, last_name, email, password, phone, company, verification_token) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssssss", $firstName, $lastName, $email, $hashedPassword, $phone, $company, $verificationToken);
        
        // Execute query
        if ($stmt->execute()) {
            // Send verification email (implementation will be in separate function)
            $this->sendVerificationEmail($email, $firstName, $verificationToken);
            
            return [
                'status' => true,
                'message' => 'Registration successful! Please check your email to verify your account.',
                'user_id' => $this->db->getLastId()
            ];
        } else {
            return [
                'status' => false,
                'message' => 'Registration failed: ' . $stmt->error
            ];
        }
    }
    
    /**
     * Login a user
     * 
     * @param string $email User's email
     * @param string $password User's password
     * @return array Status and user data
     */
    public function login($email, $password) {
        $sql = "SELECT id, first_name, last_name, email, password, is_admin, is_verified FROM users WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Check if account is verified
                if ($user['is_verified'] == 0) {
                    return [
                        'status' => false,
                        'message' => 'Your account has not been verified. Please check your email for verification link.'
                    ];
                }
                
                // Remove password from user array
                unset($user['password']);
                
                // Set user session
                $_SESSION['user'] = $user;
                
                // Update last login
                $this->updateLastLogin($user['id']);
                
                return [
                    'status' => true,
                    'message' => 'Login successful!',
                    'user' => $user
                ];
            }
        }
        
        return [
            'status' => false,
            'message' => 'Invalid email or password.'
        ];
    }
    
    /**
     * Logout current user
     */
    public function logout() {
        // Unset user session
        unset($_SESSION['user']);
        
        // Destroy the session
        session_destroy();
    }
    
    /**
     * Check if an email already exists
     * 
     * @param string $email Email to check
     * @return bool True if email exists, false otherwise
     */
    public function emailExists($email) {
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->num_rows > 0;
    }
    
    /**
     * Update last login timestamp
     * 
     * @param int $userId User ID
     */
    private function updateLastLogin($userId) {
        $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
    }
    
    /**
     * Verify a user's account using verification token
     * 
     * @param string $token Verification token
     * @return array Status and message
     */
    public function verifyAccount($token) {
        $sql = "SELECT id FROM users WHERE verification_token = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Update user to verified status
            $updateSql = "UPDATE users SET is_verified = 1, verification_token = NULL WHERE id = ?";
            $updateStmt = $this->db->prepare($updateSql);
            $updateStmt->bind_param("i", $user['id']);
            
            if ($updateStmt->execute()) {
                return [
                    'status' => true,
                    'message' => 'Your account has been verified successfully. You can now log in.'
                ];
            }
        }
        
        return [
            'status' => false,
            'message' => 'Invalid or expired verification token.'
        ];
    }
    
    /**
     * Request password reset
     * 
     * @param string $email User's email
     * @return array Status and message
     */
    public function requestPasswordReset($email) {
        if (!$this->emailExists($email)) {
            // Don't reveal that email doesn't exist for security
            return [
                'status' => true,
                'message' => 'If your email is registered, you will receive a password reset link shortly.'
            ];
        }
        
        // Generate reset token
        $resetToken = bin2hex(random_bytes(32));
        
        // Set token expiration (24 hours from now)
        $expiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
        
        // Update user with reset token
        $sql = "UPDATE users SET reset_token = ?, reset_token_expires = ? WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sss", $resetToken, $expiry, $email);
        
        if ($stmt->execute()) {
            // Send reset email
            $this->sendPasswordResetEmail($email, $resetToken);
            
            return [
                'status' => true,
                'message' => 'If your email is registered, you will receive a password reset link shortly.'
            ];
        }
        
        return [
            'status' => false,
            'message' => 'An error occurred. Please try again later.'
        ];
    }
    
    /**
     * Reset password using token
     * 
     * @param string $token Reset token
     * @param string $newPassword New password
     * @return array Status and message
     */
    public function resetPassword($token, $newPassword) {
        // Get user with valid token
        $sql = "SELECT id FROM users WHERE reset_token = ? AND reset_token_expires > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Hash new password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Update password and clear reset token
            $updateSql = "UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?";
            $updateStmt = $this->db->prepare($updateSql);
            $updateStmt->bind_param("si", $hashedPassword, $user['id']);
            
            if ($updateStmt->execute()) {
                return [
                    'status' => true,
                    'message' => 'Your password has been reset successfully. You can now log in with your new password.'
                ];
            }
        }
        
        return [
            'status' => false,
            'message' => 'Invalid or expired reset token.'
        ];
    }
    
    /**
     * Update user profile
     * 
     * @param int $userId User ID
     * @param array $data Profile data to update
     * @return array Status and message
     */
    public function updateProfile($userId, $data) {
        $allowedFields = ['first_name', 'last_name', 'phone', 'company'];
        $updates = [];
        $params = [];
        $types = "";
        
        foreach ($data as $field => $value) {
            if (in_array($field, $allowedFields)) {
                $updates[] = "$field = ?";
                $params[] = $value;
                $types .= "s";
            }
        }
        
        if (empty($updates)) {
            return [
                'status' => false,
                'message' => 'No valid fields to update.'
            ];
        }
        
        $sql = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
        $params[] = $userId;
        $types .= "i";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        
        if ($stmt->execute()) {
            return [
                'status' => true,
                'message' => 'Profile updated successfully.'
            ];
        }
        
        return [
            'status' => false,
            'message' => 'Failed to update profile: ' . $stmt->error
        ];
    }
    
    /**
     * Change user password
     * 
     * @param int $userId User ID
     * @param string $currentPassword Current password
     * @param string $newPassword New password
     * @return array Status and message
     */
    public function changePassword($userId, $currentPassword, $newPassword) {
        // Get current password
        $sql = "SELECT password FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify current password
            if (password_verify($currentPassword, $user['password'])) {
                // Hash new password
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                
                // Update password
                $updateSql = "UPDATE users SET password = ? WHERE id = ?";
                $updateStmt = $this->db->prepare($updateSql);
                $updateStmt->bind_param("si", $hashedPassword, $userId);
                
                if ($updateStmt->execute()) {
                    return [
                        'status' => true,
                        'message' => 'Password changed successfully.'
                    ];
                }
            } else {
                return [
                    'status' => false,
                    'message' => 'Current password is incorrect.'
                ];
            }
        }
        
        return [
            'status' => false,
            'message' => 'Failed to change password.'
        ];
    }
    
    /**
     * Get user by ID
     * 
     * @param int $userId User ID
     * @return array|false User data or false
     */
    public function getById($userId) {
        $sql = "SELECT id, first_name, last_name, email, phone, company, is_admin, is_verified, created_at 
                FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            return $result->fetch_assoc();
        }
        
        return false;
    }
    
    /**
     * Get all users (for admin)
     * 
     * @param int $limit Results per page
     * @param int $offset Pagination offset
     * @param string $search Search term
     * @return array Users data
     */
    public function getAllUsers($limit = 20, $offset = 0, $search = '') {
        $sql = "SELECT id, first_name, last_name, email, phone, company, is_admin, is_verified, created_at 
                FROM users";
        $params = [];
        $types = "";
        
        if (!empty($search)) {
            $sql .= " WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR company LIKE ?";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
            $types = "ssss";
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= "ii";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        
        return $users;
    }
    
    /**
     * Count total users (for pagination)
     * 
     * @param string $search Search term
     * @return int Total count
     */
    public function countUsers($search = '') {
        $sql = "SELECT COUNT(*) as total FROM users";
        $params = [];
        $types = "";
        
        if (!empty($search)) {
            $sql .= " WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR company LIKE ?";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
            $types = "ssss";
        }
        
        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['total'];
    }
    
    /**
     * Toggle user admin status (for admin)
     * 
     * @param int $userId User ID
     * @param bool $isAdmin Admin status
     * @return bool Success or failure
     */
    public function toggleAdminStatus($userId, $isAdmin) {
        $sql = "UPDATE users SET is_admin = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $admin = $isAdmin ? 1 : 0;
        $stmt->bind_param("ii", $admin, $userId);
        
        return $stmt->execute();
    }
    
    /**
     * Delete user (for admin)
     * 
     * @param int $userId User ID
     * @return bool Success or failure
     */
    public function deleteUser($userId) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $userId);
        
        return $stmt->execute();
    }
    
    /**
     * Send verification email
     * 
     * @param string $email User's email
     * @param string $firstName User's first name
     * @param string $token Verification token
     */
    private function sendVerificationEmail($email, $firstName, $token) {
        $subject = "Verify Your PPSR Check Account";
        $verificationLink = SITE_URL . "/auth/verify.php?token=" . $token;
        
        $message = "
        <html>
        <head>
            <title>Verify Your PPSR Check Account</title>
        </head>
        <body>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif;'>
                <div style='background-color: #003366; color: white; padding: 15px; text-align: center;'>
                    <h1>PPSR Check Australia</h1>
                </div>
                <div style='padding: 20px; border: 1px solid #ddd; border-top: none;'>
                    <h2>Hello $firstName,</h2>
                    <p>Thank you for registering with PPSR Check Australia. To complete your registration, please verify your email address by clicking the button below:</p>
                    <p style='text-align: center;'>
                        <a href='$verificationLink' style='display: inline-block; padding: 10px 20px; background-color: #003366; color: white; text-decoration: none; border-radius: 5px;'>Verify Email Address</a>
                    </p>
                    <p>Or copy and paste the following link into your browser:</p>
                    <p>$verificationLink</p>
                    <p>If you did not create an account, please ignore this email.</p>
                    <p>Thank you,<br>The PPSR Check Australia Team</p>
                </div>
                <div style='text-align: center; padding: 10px; font-size: 12px; color: #888;'>
                    <p>© " . date("Y") . " PPSR Check Australia. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: PPSR Check Australia <noreply@ppsrcheck.com.au>" . "\r\n";
        
        mail($email, $subject, $message, $headers);
    }
    
    /**
     * Send password reset email
     * 
     * @param string $email User's email
     * @param string $token Reset token
     */
    private function sendPasswordResetEmail($email, $token) {
        $subject = "Reset Your PPSR Check Password";
        $resetLink = SITE_URL . "/auth/reset_password.php?token=" . $token;
        
        $message = "
        <html>
        <head>
            <title>Reset Your PPSR Check Password</title>
        </head>
        <body>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif;'>
                <div style='background-color: #003366; color: white; padding: 15px; text-align: center;'>
                    <h1>PPSR Check Australia</h1>
                </div>
                <div style='padding: 20px; border: 1px solid #ddd; border-top: none;'>
                    <h2>Password Reset Request</h2>
                    <p>We received a request to reset your password. If you didn't make this request, you can safely ignore this email.</p>
                    <p>To reset your password, click the button below:</p>
                    <p style='text-align: center;'>
                        <a href='$resetLink' style='display: inline-block; padding: 10px 20px; background-color: #003366; color: white; text-decoration: none; border-radius: 5px;'>Reset Password</a>
                    </p>
                    <p>Or copy and paste the following link into your browser:</p>
                    <p>$resetLink</p>
                    <p>This link will expire in 24 hours.</p>
                    <p>Thank you,<br>The PPSR Check Australia Team</p>
                </div>
                <div style='text-align: center; padding: 10px; font-size: 12px; color: #888;'>
                    <p>© " . date("Y") . " PPSR Check Australia. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: PPSR Check Australia <noreply@ppsrcheck.com.au>" . "\r\n";
        
        mail($email, $subject, $message, $headers);
    }
}
