<?php
/**
 * Main entry point for the PPSR Check Australia website
 */
require_once './config/config.php';

// Check if a specific page is requested
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Validate the page parameter to prevent directory traversal
$page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);

// Set the page title
$pageTitle = 'PPSR Check Australia';
$metaDescription = 'Check vehicle security interests on the Australian Personal Property Securities Register (PPSR)';

// Load the requested page
$pagePath = "./pages/{$page}.php";

// Check if the page exists
if (!file_exists($pagePath)) {
    // Page not found, redirect to home
    header('Location: index.php');
    exit;
}

// Include the header
include_once './includes/header.php';

// Include the requested page
include_once $pagePath;

// Include the footer
include_once './includes/footer.php';
?>
