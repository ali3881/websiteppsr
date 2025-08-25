<?php
/**
 * VIN Search API Endpoint
 * Processes VIN search requests and returns results
 */
require_once '../config/config.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => false,
        'message' => 'Only POST requests are allowed'
    ]);
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => false,
        'message' => 'Authentication required',
        'redirect' => '/auth/login.php'
    ]);
    exit;
}

// Get user ID
$userId = $_SESSION['user']['id'];

// Get VIN from POST data
$vin = isset($_POST['vin']) ? trim($_POST['vin']) : '';

// Validate VIN
if (empty($vin) || strlen($vin) !== 17 || !preg_match('/^[A-HJ-NPR-Z0-9]{17}$/i', $vin)) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => false,
        'message' => 'Please enter a valid 17-character VIN (Vehicle Identification Number).'
    ]);
    exit;
}

// Initialize database, logger, and API client
$db = new Database();
$logger = new Logger($db);
$ppsrApi = new PPSRApi($db, $logger);

try {
    // Start the search
    $result = $ppsrApi->searchByVIN($userId, $vin);
    
    // If search successful
    if ($result['status']) {
        // Generate a payment ID for the search
        $payment = new Payment($db);
        $paymentIntent = $payment->createPaymentIntent($userId, $result['search_id']);
        
        // Return the search result with payment intent
        header('Content-Type: application/json');
        echo json_encode([
            'status' => true,
            'search_id' => $result['search_id'],
            'payment_required' => true,
            'payment_intent' => $paymentIntent,
            'redirect' => '/payment/process.php?search_id=' . $result['search_id']
        ]);
        exit;
    } else {
        // Search failed
        header('Content-Type: application/json');
        echo json_encode([
            'status' => false,
            'message' => $result['message']
        ]);
        exit;
    }
} catch (Exception $e) {
    // Log the exception
    $logger->logError('VIN Search API Exception', [
        'user_id' => $userId,
        'vin' => $vin,
        'error' => $e->getMessage()
    ]);
    
    // Return error response
    header('Content-Type: application/json');
    echo json_encode([
        'status' => false,
        'message' => 'An error occurred while processing your request. Please try again later.'
    ]);
    exit;
}
