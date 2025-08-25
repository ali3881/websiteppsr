<?php
/**
 * Account verification page for PPSR Check Australia
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include configuration
require_once '../config/config.php';

// Initialize variables
$token = isset($_GET['token']) ? trim($_GET['token']) : '';
$verified = false;
$error = '';

// Process verification if token exists
if (!empty($token)) {
    $user = new User($db);
    $result = $user->verifyAccount($token);
    
    if ($result['status']) {
        $verified = true;
        
        // Log the verification
        $logger = new Logger($db);
        $logger->logError('Account Verified', [
            'token' => substr($token, 0, 8) . '...', // Log only part of the token for security
            'ip' => $_SERVER['REMOTE_ADDR']
        ]);
    } else {
        $error = $result['message'];
    }
}

// Set page title
$pageTitle = 'Verify Account | PPSR Check Australia';
$metaDescription = 'Verify your PPSR Check Australia account';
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
                
                <!-- Verification Status -->
                <div class="auth-form">
                    <h2>Account Verification</h2>
                    
                    <?php if (empty($token)): ?>
                        <div class="alert alert-warning">
                            <h4>Verification Link Required</h4>
                            <p>No verification token was provided. Please use the link from the verification email we sent you.</p>
                            <p>If you didn't receive a verification email, you can <a href="/auth/login.php">login to your account</a> and request a new verification email.</p>
                        </div>
                    <?php elseif ($verified): ?>
                        <div class="alert alert-success">
                            <h4><i class="fas fa-check-circle"></i> Account Verified!</h4>
                            <p>Your account has been successfully verified. You can now log in and access all features of PPSR Check Australia.</p>
                            <div class="text-center mt-4">
                                <a href="/auth/login.php" class="btn btn-primary">Login to Your Account</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger">
                            <h4><i class="fas fa-times-circle"></i> Verification Failed</h4>
                            <p><?php echo !empty($error) ? $error : 'The verification link is invalid or has expired.'; ?></p>
                            <p>Please try again or contact our support team for assistance.</p>
                        </div>
                        <div class="text-center mt-4">
                            <a href="/auth/login.php" class="btn btn-primary">Back to Login</a>
                            <a href="/pages/contact.php" class="btn btn-secondary">Contact Support</a>
                        </div>
                    <?php endif; ?>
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
