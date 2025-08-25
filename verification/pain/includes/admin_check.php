<?php
/**
 * Admin check for admin-only pages
 * Include this file at the beginning of admin pages
 */

// Include authentication check first
require_once 'auth_check.php';

// Check if user is an admin
if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) {
    // Set flash message
    $_SESSION['flash_message'] = 'You do not have permission to access this page.';
    $_SESSION['flash_type'] = 'error';
    
    // Redirect to dashboard
    header('Location: /pages/dashboard.php');
    exit;
}
