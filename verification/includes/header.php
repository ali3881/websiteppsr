<?php
/**
 * Header Template with Admin Check and Logout Functionality
 * 
 * This file contains the header template for the PPSR website with a direct
 * check for admin@example.com to ensure the admin link appears in navigation.
 * It also includes proper logout functionality.
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION = array();
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    
    header('Location: index.php');
    exit;
}

$currentPage = isset($_GET['page']) ? $_GET['page'] : 'home';
$loggedIn = isset($_SESSION['user_id']) ? true : false;

$isAdmin = false;
if ($loggedIn && isset($_SESSION['user_email'])) {
    if ($_SESSION['user_email'] === 'admin@example.com') {
        $isAdmin = true;
        $_SESSION['is_admin'] = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('SITE_NAME') ? SITE_NAME : 'PPSR Security Check'; ?> - <?php echo ucfirst($currentPage); ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: <?php echo defined('PRIMARY_COLOR') ? PRIMARY_COLOR : '#0056b3'; ?>;
            --secondary-color: <?php echo defined('SECONDARY_COLOR') ? SECONDARY_COLOR : '#6c757d'; ?>;
            --background-color: <?php echo defined('BACKGROUND_COLOR') ? BACKGROUND_COLOR : '#f8f9fa'; ?>;
            --text-color: <?php echo defined('TEXT_COLOR') ? TEXT_COLOR : '#212529'; ?>;
        }
        
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: var(--background-color);
            padding-top: 76px;
        }
        
        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-brand img {
            max-height: 40px;
        }
        
        .navbar-nav .nav-link {
            color: var(--text-color);
            font-weight: 500;
            padding: 0.5rem 1rem;
        }
        
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary-color);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #004494;
            border-color: #004494;
        }
        
        .container {
            padding: 20px 15px;
        }
        
        h1, h2, h3 {
            color: var(--primary-color);
        }
        
        .alert {
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .footer {
            background-color: #fff;
            padding: 40px 0;
            margin-top: 50px;
            border-top: 1px solid #eee;
        }
        
        <?php echo defined('CUSTOM_CSS') ? CUSTOM_CSS : ''; ?>
    </style>
</head>
<body>
   
    <!-- Main Content Container -->
    <div class="container main-content">
