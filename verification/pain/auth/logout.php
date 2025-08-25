<?php
/**
 * Logout script for PPSR Check Australia
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include configuration
require_once '../config/config.php';

// Log the logout activity if user is logged in
if (isset($_SESSION['user'])) {
    $db = new Database();
    $logger = new Logger($db);
    $logger->logUserActivity($_SESSION['user']['id'], 'logout', [
        'ip' => $_SERVER['REMOTE_ADDR']
    ]);
}

// Clear remember me cookie if exists
if (isset($_COOKIE['remember_user'])) {
    setcookie('remember_user', '', time() - 3600, '/');
}

// Unset all of the session variables
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session
session_destroy();

// Set logout flash message
session_start();
$_SESSION['flash_message'] = 'You have been successfully logged out.';
$_SESSION['flash_type'] = 'success';

// Redirect to login page
header('Location: /auth/login.php');
exit;
