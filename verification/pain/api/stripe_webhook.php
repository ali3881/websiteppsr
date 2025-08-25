<?php
/**
 * Stripe Webhook Endpoint
 * Process webhook events from Stripe for payment status updates
 */
require_once '../config/config.php';

// Initialize database, logger, and payment
$db = new Database();
$logger = new Logger($db);
$payment = new Payment($db);

try {
    // Retrieve the request's body and parse it as JSON
    $input = @file_get_contents('php://input');
    $event = json_decode($input);
    
    // Verify the event using the Stripe signature
    $signature = isset($_SERVER['HTTP_STRIPE_SIGNATURE']) ? $_SERVER['HTTP_STRIPE_SIGNATURE'] : '';
    
    // Process the webhook
    $result = $payment->processStripeWebhook($input, $signature);
    
    if ($result['status']) {
        // Log successful webhook processing
        $logger->logPayment(0, 'webhook_processed', [
            'event_type' => $event->type ?? 'unknown',
            'event_id' => $event->id ?? 'unknown',
            'message' => $result['message']
        ]);
        
        http_response_code(200);
        echo json_encode(['status' => 'success']);
    } else {
        // Log webhook processing failure
        $logger->logError('Webhook Processing Failed', [
            'event_type' => $event->type ?? 'unknown',
            'event_id' => $event->id ?? 'unknown',
            'error' => $result['message']
        ]);
        
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => $result['message']]);
    }
} catch (Exception $e) {
    // Log exception
    $logger->logError('Stripe Webhook Exception', [
        'error' => $e->getMessage()
    ]);
    
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Internal server error']);
}
