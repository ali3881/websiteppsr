<?php
/**
 * Profile page for PPSR Check Australia
 * Allows users to update their account information
 */

// Set page title
$pageTitle = 'My Profile | PPSR Check Australia';
$metaDescription = 'Update your account information and manage your PPSR Check Australia profile';

// Include authentication check
require_once '../includes/auth_check.php';

// Initialize database and classes
$db = new Database();
$user = new User($db);
$logger = new Logger($db);

// Get user ID from session
$userId = $_SESSION['user']['id'];

// Get user data
$userData = $user->getById($userId);
if (!$userData) {
    // Set flash message
    $_SESSION['flash_message'] = 'Failed to retrieve user data.';
    $_SESSION['flash_type'] = 'error';
    
    // Redirect to dashboard
    header('Location: /pages/dashboard.php');
    exit;
}

// Initialize variables for error/success messages
$profileUpdated = false;
$passwordUpdated = false;
$profileErrors = [];
$passwordErrors = [];

// Handle profile update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // Get form data
    $firstName = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $lastName = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $company = isset($_POST['company']) ? trim($_POST['company']) : '';
    
    // Validate form data
    if (empty($firstName)) {
        $profileErrors[] = 'First name is required';
    }
    
    if (empty($lastName)) {
        $profileErrors[] = 'Last name is required';
    }
    
    // If no errors, update profile
    if (empty($profileErrors)) {
        $profileData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => $phone,
            'company' => $company
        ];
        
        $result = $user->updateProfile($userId, $profileData);
        
        if ($result['status']) {
            $profileUpdated = true;
            
            // Log the activity
            $logger->logUserActivity($userId, 'profile_update', [
                'updated_fields' => array_keys($profileData)
            ]);
            
            // Update session data
            $_SESSION['user']['first_name'] = $firstName;
            $_SESSION['user']['last_name'] = $lastName;
            
            // Refresh user data
            $userData = $user->getById($userId);
        } else {
            $profileErrors[] = $result['message'];
        }
    }
}

// Handle password change form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    // Get form data
    $currentPassword = isset($_POST['current_password']) ? $_POST['current_password'] : '';
    $newPassword = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    
    // Validate form data
    if (empty($currentPassword)) {
        $passwordErrors[] = 'Current password is required';
    }
    
    if (empty($newPassword)) {
        $passwordErrors[] = 'New password is required';
    } elseif (strlen($newPassword) < 8) {
        $passwordErrors[] = 'New password must be at least 8 characters long';
    }
    
    if ($newPassword !== $confirmPassword) {
        $passwordErrors[] = 'New password and confirmation do not match';
    }
    
    // If no errors, change password
    if (empty($passwordErrors)) {
        $result = $user->changePassword($userId, $currentPassword, $newPassword);
        
        if ($result['status']) {
            $passwordUpdated = true;
            
            // Log the activity
            $logger->logUserActivity($userId, 'password_change', []);
        } else {
            $passwordErrors[] = $result['message'];
        }
    }
}
?>

<!-- Page Header -->
<div class="page-header" style="background-color: #f8f9fa; padding: 30px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1>My Profile</h1>
                <p class="lead">Manage your account information</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="/pages/dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Profile Section -->
<section class="section">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="dashboard-card">
                    <div class="text-center mb-4">
                        <div class="avatar-placeholder bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px; font-size: 2rem;">
                            <?php echo strtoupper(substr($userData['first_name'], 0, 1) . substr($userData['last_name'], 0, 1)); ?>
                        </div>
                        <h4 class="mt-3"><?php echo htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']); ?></h4>
                        <p class="text-muted"><?php echo $userData['is_admin'] ? 'Administrator' : 'Member'; ?></p>
                    </div>
                    
                    <div class="list-group">
                        <a href="#profile-info" class="list-group-item list-group-item-action active">Profile Information</a>
                        <a href="#change-password" class="list-group-item list-group-item-action">Change Password</a>
                        <a href="/pages/dashboard.php" class="list-group-item list-group-item-action">Dashboard</a>
                        <a href="/pages/reports.php" class="list-group-item list-group-item-action">My Reports</a>
                        <a href="/auth/logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Profile Information -->
                <div class="dashboard-card mb-4" id="profile-info">
                    <h3>Profile Information</h3>
                    
                    <?php if ($profileUpdated): ?>
                        <div class="alert alert-success">
                            Your profile has been updated successfully.
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($profileErrors)): ?>
                        <div class="alert alert-danger">
                            <h5>Please fix the following errors:</h5>
                            <ul>
                                <?php foreach ($profileErrors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($userData['first_name']); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($userData['last_name']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($userData['email']); ?>" disabled>
                            <small class="form-text text-muted">Email address cannot be changed. Please contact support if you need to update your email.</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($userData['phone'] ?? ''); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="company" class="form-label">Company (Optional)</label>
                                <input type="text" class="form-control" id="company" name="company" value="<?php echo htmlspecialchars($userData['company'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="member_since" class="form-label">Member Since</label>
                            <input type="text" class="form-control" id="member_since" value="<?php echo date('d M Y', strtotime($userData['created_at'])); ?>" disabled>
                        </div>
                        
                        <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
                
                <!-- Change Password -->
                <div class="dashboard-card" id="change-password">
                    <h3>Change Password</h3>
                    
                    <?php if ($passwordUpdated): ?>
                        <div class="alert alert-success">
                            Your password has been changed successfully.
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($passwordErrors)): ?>
                        <div class="alert alert-danger">
                            <h5>Please fix the following errors:</h5>
                            <ul>
                                <?php foreach ($passwordErrors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                            <small class="form-text text-muted">Password must be at least 8 characters long.</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        
                        <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
