<?php
/**
 * Forgot Password page for PPSR Check Australia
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
$email = '';
$errors = [];
$success = false;

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    
    // Validate form data
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address';
    }
    
    // If no errors, process the request
    if (empty($errors)) {
        $user = new User($db);
        $result = $user->requestPasswordReset($email);
        
        // Always show success message even if email doesn't exist
        // This is for security to prevent email enumeration
        $success = true;
        
        // Log the activity if email exists
        if ($result['status']) {
            $logger = new Logger($db);
            // We don't have user ID here, but the User class knows if email exists
            $logger->logError('Password Reset Requested', [
                'email' => $email,
                'ip' => $_SERVER['REMOTE_ADDR']
            ]);
        }
    }
}

// Set page title
$pageTitle = 'Forgot Password | PPSR Check Australia';
$metaDescription = 'Reset your PPSR Check Australia account password';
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
                
                <!-- Forgot Password Form -->
                <div class="auth-form">
                    <h2>Forgot Password</h2>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <h4>Email Sent!</h4>
                            <p>If your email address is registered in our system, you will receive a password reset link shortly. Please check your inbox and follow the instructions to reset your password.</p>
                            <p>The reset link will expire in 24 hours.</p>
                            <p><a href="/auth/login.php" class="btn btn-primary mt-3">Return to Login</a></p>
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
                        
                        <p>Enter your email address and we'll send you a link to reset your password.</p>
                        
                        <form method="post" action="">
                            <div class="form-group mb-4">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
                        </form>
                    <?php endif; ?>
                    
                    <div class="auth-links mt-4">
                        <a href="/auth/login.php">Back to Login</a>
                        <span class="mx-2">|</span>
                        <a href="/auth/register.php">Create an Account</a>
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
