<?php
/**
 * Authentication check for protected pages
 * Include this file at the beginning of pages that require authentication
 */

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    // Store the requested URL for redirection after login
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    
    // Set flash message
    $_SESSION['flash_message'] = 'Please log in to access this page.';
    $_SESSION['flash_type'] = 'warning';
    
    // Redirect to login page
    header('Location: /auth/login.php');
    exit;
}

// Check if account is verified
if ($_SESSION['user']['is_verified'] == 0) {
    // Set flash message
    $_SESSION['flash_message'] = 'Please verify your email address to access all features. Check your email for verification link.';
    $_SESSION['flash_type'] = 'warning';
    
    // Redirect to dashboard with limited access
    if (basename($_SERVER['PHP_SELF']) !== 'dashboard.php') {
        header('Location: /pages/dashboard.php');
        exit;
    }
}
