<?php
/**
 * Reset Password page for PPSR Check Australia
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is already logged in
if (isset($_SESSION['user'])) {
    // Redirect to dashboard
    header('Location: /pages/dashboard.php');
    exit;
}

// Include configuration
require_once '../config/config.php';

// Initialize variables
$token = isset($_GET['token']) ? trim($_GET['token']) : '';
$errors = [];
$success = false;
$invalidToken = false;

// Verify token is present
if (empty($token)) {
    $invalidToken = true;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$invalidToken) {
    // Get form data
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $submittedToken = isset($_POST['token']) ? trim($_POST['token']) : '';
    
    // Validate form data
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long';
    }
    
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match';
    }
    
    if (empty($submittedToken) || $submittedToken !== $token) {
        $errors[] = 'Invalid or missing token';
    }
    
    // If no errors, reset the password
    if (empty($errors)) {
        $user = new User($db);
        $result = $user->resetPassword($token, $password);
        
        if ($result['status']) {
            $success = true;
            
            // Log the activity
            $logger = new Logger($db);
            $logger->logError('Password Reset Completed', [
                'token' => substr($token, 0, 8) . '...', // Log only part of the token for security
                'ip' => $_SERVER['REMOTE_ADDR']
            ]);
        } else {
            $errors[] = $result['message'];
        }
    }
}

// Set page title
$pageTitle = 'Reset Password | PPSR Check Australia';
$metaDescription = 'Set a new password for your PPSR Check Australia account';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $metaDescription; ?>">
    <title><?php echo $pageTitle; ?></title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <!-- Logo -->
                <div class="text-center mb-4">
                    <a href="/" class="logo">PPSR <span>Check Australia</span></a>
                </div>
                
                <!-- Reset Password Form -->
                <div class="auth-form">
                    <h2>Reset Password</h2>
                    
                    <?php if ($invalidToken): ?>
                        <div class="alert alert-danger">
                            <h4>Invalid Reset Link</h4>
                            <p>The password reset link is invalid or has expired. Please request a new password reset link.</p>
                            <p><a href="/auth/forgot_password.php" class="btn btn-primary mt-3">Request New Link</a></p>
                        </div>
                    <?php elseif ($success): ?>
                        <div class="alert alert-success">
                            <h4>Password Reset Successful!</h4>
                            <p>Your password has been reset successfully. You can now log in with your new password.</p>
                            <p><a href="/auth/login.php" class="btn btn-primary mt-3">Login Now</a></p>
                        </div>
                    <?php else: ?>
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <p>Enter your new password below.</p>
                        
                        <form method="post" action="">
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                            
                            <div class="form-group mb-3">
                                <label for="password">New Password</label>
                                <input type="password" id="password" name="password" class="form-control" required>
                                <small class="form-text text-muted">Password must be at least 8 characters long.</small>
                            </div>
                            
                            <div class="form-group mb-4">
                                <label for="confirm_password">Confirm New Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
                        </form>
                    <?php endif; ?>
                    
                    <div class="auth-links mt-4">
                        <a href="/auth/login.php">Back to Login</a>
                    </div>
                </div>
                
                <!-- Back to Home -->
                <div class="text-center mt-4">
                    <a href="/" class="btn btn-link">
                        <i class="fas fa-arrow-left"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
