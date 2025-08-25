<?php
/**
 * Create Stripe Checkout Session
 * 
 * This file creates a Stripe checkout session and redirects to the Stripe hosted payment page.
 */

require_once 'includes/functions.php';
require_once 'includes/config.php';
require_once 'vendor/autoload.php'; // Assuming Stripe PHP SDK is installed via Composer

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['search_params'])) {
    header('Location: index.php?page=search&error=no_search_params');
    exit;
}

$searchParams = $_SESSION['search_params'];
$identifier = $searchParams['identifier'];
$state = $searchParams['state'];
$searchType = $searchParams['type'];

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

$reference = 'PPSR-' . time() . '-' . rand(1000, 9999);

$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : session_id();

try {
    $checkout_session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency' => 'aud',
                'product_data' => [
                    'name' => 'PPSR Search',
                    'description' => $searchType === 'vin' ? "VIN Search: $identifier" : "Registration Search: $identifier ($state)",
                ],
                'unit_amount' => defined('SEARCH_FEE') ? (SEARCH_FEE * 100) : 100, // Convert to cents
            ],
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => 'https://ppsrsecuritycheck.com.au/payment_success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => 'https://ppsrsecuritycheck.com.au/payment_cancelled.html',
        'metadata' => [
            'identifier' => $identifier,
            'state' => $state,
            'type' => $searchType,
            'user_id' => $userId,
            'reference' => $reference
        ],
    ]);
    
    $_SESSION['checkout_session_id'] = $checkout_session->id;
    $_SESSION['search_reference'] = $reference;
    
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'checkout_url' => $checkout_session->url
        ]);
        exit;
    }
    
    header("Location: " . $checkout_session->url);
    exit;
} catch (Exception $e) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
        exit;
    }
    
    header('Location: index.php?page=search&error=payment_error');
    exit;
}
?>
