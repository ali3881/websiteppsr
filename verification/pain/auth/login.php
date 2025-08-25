<?php
/**
 * Login page for PPSR Check Australia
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
$password = '';
$errors = [];
$redirectUrl = isset($_SESSION['redirect_url']) ? $_SESSION['redirect_url'] : '/pages/dashboard.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $remember = isset($_POST['remember']) ? true : false;
    
    // Validate form data
    if (empty($email)) {
        $errors[] = 'Email is required';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    }
    
    // If no errors, attempt login
    if (empty($errors)) {
        $user = new User($db);
        $result = $user->login($email, $password);
        
        if ($result['status']) {
            // Set remember me cookie if requested
            if ($remember) {
                // Set a cookie that lasts for 30 days
                setcookie('remember_user', $email, time() + (86400 * 30), '/');
            }
            
            // Log the login activity
            $logger = new Logger($db);
            $logger->logUserActivity($result['user']['id'], 'login', [
                'ip' => $_SERVER['REMOTE_ADDR']
            ]);
            
            // Clear the redirect URL from session
            if (isset($_SESSION['redirect_url'])) {
                unset($_SESSION['redirect_url']);
            }
            
            // Redirect to the original requested page or dashboard
            header('Location: ' . $redirectUrl);
            exit;
        } else {
            $errors[] = $result['message'];
        }
    }
}

// Set page title
$pageTitle = 'Login | PPSR Check Australia';
$metaDescription = 'Login to your PPSR Check Australia account to access your dashboard, search history, and reports';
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
                
                <!-- Login Form -->
                <div class="auth-form">
                    <h2>Login to Your Account</h2>
                    
                    <?php if (isset($_SESSION['flash_message'])): ?>
                        <div class="alert <?php echo isset($_SESSION['flash_type']) && $_SESSION['flash_type'] === 'error' ? 'alert-danger' : 'alert-info'; ?>">
                            <?php echo $_SESSION['flash_message']; ?>
                        </div>
                        <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
                    <?php endif; ?>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post" action="">
                        <div class="form-group mb-3">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input type="checkbox" id="remember" name="remember" class="form-check-input">
                            <label for="remember" class="form-check-label">Remember me</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    
                    <div class="auth-links mt-4">
                        <a href="/auth/forgot_password.php">Forgot Password?</a>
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
