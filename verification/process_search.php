<?php
/**
 * Process Search Form
 * 
 * This file handles the search form submission and redirects to Stripe Checkout.
 */

require_once 'includes/functions.php';
require_once 'includes/config.php';

if (!function_exists('sanitizeInput')) {
    function sanitizeInput($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = isset($_POST['identifier']) ? sanitizeInput($_POST['identifier']) : '';
    $state = isset($_POST['state']) ? sanitizeInput($_POST['state']) : '';
    
    if (empty($identifier)) {
        header('Location: index.php?page=search&error=empty_identifier');
        exit;
    }
    
    $isVin = (strlen($identifier) === 17 && preg_match('/^[A-HJ-NPR-Z0-9]{17}$/i', $identifier));
    
    if (!$isVin && empty($state)) {
        header('Location: index.php?page=search&error=state_required');
        exit;
    }
    
    $_SESSION['search_params'] = [
        'identifier' => $identifier,
        'state' => $state,
        'type' => $isVin ? 'vin' : 'registration'
    ];
    
    header('Location: create-checkout.php');
    exit;
} else {
    header('Location: index.php?page=search');
    exit;
}
?>
