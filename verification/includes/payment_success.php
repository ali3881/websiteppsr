<?php
/**
 * Payment Success Handler
 * 
 * This file handles successful payments and initiates the PPSR search.
 */

require_once 'includes/functions.php';
require_once 'includes/config.php';
require_once 'vendor/autoload.php'; // Assuming Stripe PHP SDK is installed via Composer

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$stripeSecretKey = '';
if (defined('STRIPE_SECRET_KEY')) {
    $stripeSecretKey = STRIPE_SECRET_KEY;
} elseif (file_exists(__DIR__ . '/.env')) {
    $env = parse_ini_file(__DIR__ . '/.env');
    $stripeSecretKey = $env['STRIPE_SECRET'] ?? '';
}

if (empty($stripeSecretKey)) {
    die('Stripe secret key not found. Please check your configuration.');
}

\Stripe\Stripe::setApiKey($stripeSecretKey);

if (!isset($_GET['session_id'])) {
    header('Location: index.php?page=search&error=no_session_id');
    exit;
}

$sessionId = $_GET['session_id'];

try {
    $session = \Stripe\Checkout\Session::retrieve($sessionId);
    
    if ($session->payment_status !== 'paid') {
        header('Location: index.php?page=search&error=payment_not_completed');
        exit;
    }
    
    $identifier = $session->metadata->identifier ?? '';
    $state = $session->metadata->state ?? '';
    $searchType = $session->metadata->type ?? '';
    $userId = $session->metadata->user_id ?? '';
    $reference = $session->metadata->reference ?? '';
    
    $_SESSION['search_params'] = [
        'identifier' => $identifier,
        'state' => $state,
        'type' => $searchType,
        'reference' => $reference,
        'payment_id' => $sessionId
    ];
    
    if ($searchType === 'vin') {
        header('Location: search_results.php?type=vin&identifier=' . urlencode($identifier) . '&reference=' . urlencode($reference));
    } else {
        header('Location: search_results.php?type=registration&identifier=' . urlencode($identifier) . '&state=' . urlencode($state) . '&reference=' . urlencode($reference));
    }
    exit;
} catch (Exception $e) {
    error_log('Payment verification error: ' . $e->getMessage());
    
    header('Location: index.php?page=search&error=payment_verification_failed');
    exit;
}
?>
