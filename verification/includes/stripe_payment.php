<?php
/**
 * Stripe Payment Integration
 * 
 * This file contains functions for integrating with the Stripe payment gateway.
 * It handles creating checkout sessions, processing successful payments, and
 * retrieving payment information.
 */

if (!defined('STRIPE_PUBLIC_KEY') || !defined('STRIPE_SECRET_KEY')) {
    if (file_exists(__DIR__ . '/../.env')) {
        $env = parse_ini_file(__DIR__ . '/../.env');
        if (!defined('STRIPE_PUBLIC_KEY')) define('STRIPE_PUBLIC_KEY', $env['STRIPE_PUBLIC'] ?? '');
        if (!defined('STRIPE_SECRET_KEY')) define('STRIPE_SECRET_KEY', $env['STRIPE_SECRET'] ?? '');
    }
}

if (!defined('SITE_URL')) {
    define('SITE_URL', 'https://ppsrsecuritycheck.com.au');
}

/**
 * Get Stripe API keys from the database
 * 
 * @return array The Stripe API keys
 */
function getStripeApiKeys() {
    global $conn;
    
    $keys = [
        'public_key' => defined('STRIPE_PUBLIC_KEY') ? STRIPE_PUBLIC_KEY : '',
        'secret_key' => defined('STRIPE_SECRET_KEY') ? STRIPE_SECRET_KEY : ''
    ];
    
    if (empty($keys['public_key']) || empty($keys['secret_key'])) {
        try {
            $stmt = $conn->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('stripe_public_key', 'stripe_secret_key')");
            if ($stmt) {
                $stmt->execute();
                $result = $stmt->get_result();
                
                while ($row = $result->fetch_assoc()) {
                    if ($row['setting_key'] === 'stripe_public_key') {
                        $keys['public_key'] = $row['setting_value'];
                    } elseif ($row['setting_key'] === 'stripe_secret_key') {
                        $keys['secret_key'] = $row['setting_value'];
                    }
                }
            }
        } catch (Exception $e) {
            error_log("Error getting Stripe API keys: " . $e->getMessage());
        }
    }
    
    return $keys;
}

/**
 * Create a Stripe Checkout Session
 * 
 * @param float $amount The amount to charge
 * @param string $reference A reference for the payment
 * @param array $metadata Additional metadata for the payment
 * @return array The checkout session data
 */
function createCheckoutSession($amount, $reference, $metadata = []) {
    $keys = getStripeApiKeys();
    
    if (empty($keys['secret_key'])) {
        return [
            'success' => false,
            'error' => 'Stripe API key not configured'
        ];
    }
    
    if (!class_exists('\\Stripe\\Stripe')) {
        if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
            require_once __DIR__ . '/../vendor/autoload.php';
        } elseif (file_exists(__DIR__ . '/../stripe-php/init.php')) {
            require_once __DIR__ . '/../stripe-php/init.php';
        } else {
            return [
                'success' => false,
                'error' => 'Stripe library not found'
            ];
        }
    }
    
    try {
        \Stripe\Stripe::setApiKey($keys['secret_key']);
        
        $curlOptions = [
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ];
        
        \Stripe\ApiRequestor::setHttpClient(
            new \Stripe\HttpClient\CurlClient($curlOptions)
        );
        
        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'aud',
                    'product_data' => [
                        'name' => 'PPSR Search',
                        'description' => 'Personal Property Securities Register Search'
                    ],
                    'unit_amount' => round($amount * 100)
                ],
                'quantity' => 1
            ]],
            'mode' => 'payment',
            'success_url' => 'https://ppsrsecuritycheck.com.au/payment_success.php?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => 'https://ppsrsecuritycheck.com.au/payment_cancelled.html',
            'metadata' => $metadata
        ]);
        
        return [
            'success' => true,
            'checkout_url' => $session->url,
            'session_id' => $session->id
        ];
    } catch (\Stripe\Exception\ApiErrorException $e) {
        error_log("Stripe API Error: " . $e->getMessage());
        
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    } catch (Exception $e) {
        error_log("Error creating Stripe checkout session: " . $e->getMessage());
        
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}

/**
 * Process a successful payment
 * 
 * @param string $sessionId The Stripe Checkout Session ID
 * @param int $paymentId The payment ID in the database
 * @return array The payment data
 */
function processSuccessfulPayment($sessionId, $paymentId = null) {
    global $conn;
    
    $keys = getStripeApiKeys();
    
    if (empty($keys['secret_key'])) {
        return [
            'success' => false,
            'error' => 'Stripe API key not configured'
        ];
    }
    
    if (!class_exists('\\Stripe\\Stripe')) {
        if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
            require_once __DIR__ . '/../vendor/autoload.php';
        } elseif (file_exists(__DIR__ . '/../stripe-php/init.php')) {
            require_once __DIR__ . '/../stripe-php/init.php';
        } else {
            return [
                'success' => false,
                'error' => 'Stripe library not found'
            ];
        }
    }
    
    try {
        \Stripe\Stripe::setApiKey($keys['secret_key']);
        
        $session = \Stripe\Checkout\Session::retrieve($sessionId);
        
        if ($session->payment_status !== 'paid') {
            return [
                'success' => false,
                'error' => 'Payment not completed'
            ];
        }
        
        $metadata = $session->metadata->toArray();
        $amount = $session->amount_total / 100;
        
        if ($paymentId) {
            $stmt = $conn->prepare("UPDATE payments SET status = 'completed', transaction_id = ? WHERE id = ?");
            $stmt->bind_param("si", $sessionId, $paymentId);
            $stmt->execute();
        } else {
            $userId = isset($metadata['user_id']) ? $metadata['user_id'] : null;
            
            $stmt = $conn->prepare("INSERT INTO payments (user_id, amount, transaction_id, status, payment_method) VALUES (?, ?, ?, 'completed', 'stripe')");
            $stmt->bind_param("sds", $userId, $amount, $sessionId);
            $stmt->execute();
            $paymentId = $stmt->insert_id;
        }
        
        return [
            'success' => true,
            'payment_id' => $paymentId,
            'session_id' => $sessionId,
            'amount' => $amount,
            'identifier' => $metadata['identifier'] ?? null,
            'state' => $metadata['state'] ?? null,
            'user_id' => $metadata['user_id'] ?? null
        ];
    } catch (\Stripe\Exception\ApiErrorException $e) {
        error_log("Stripe API Error: " . $e->getMessage());
        
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    } catch (Exception $e) {
        error_log("Error processing Stripe payment: " . $e->getMessage());
        
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}

/**
 * Check if the Stripe API is configured and working
 * 
 * @return bool Whether the Stripe API is working
 */
function checkStripeApiConnection() {
    $keys = getStripeApiKeys();
    
    if (empty($keys['secret_key'])) {
        return false;
    }
    
    if (!class_exists('\\Stripe\\Stripe')) {
        if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
            require_once __DIR__ . '/../vendor/autoload.php';
        } elseif (file_exists(__DIR__ . '/../stripe-php/init.php')) {
            require_once __DIR__ . '/../stripe-php/init.php';
        } else {
            return false;
        }
    }
    
    try {
        \Stripe\Stripe::setApiKey($keys['secret_key']);
        \Stripe\Balance::retrieve();
        return true;
    } catch (Exception $e) {
        error_log("Stripe API Connection Error: " . $e->getMessage());
        return false;
    }
}
?>
