<?php
/**
 * Search Options Page
 * 
 * This file displays vehicle information and allows users to select
 * between different report options before proceeding to payment.
 */

if (!function_exists('sanitizeInput')) {
    function sanitizeInput($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
}

if (file_exists(__DIR__ . '/functions.php')) {
    require_once __DIR__ . '/functions.php';
} elseif (file_exists(__DIR__ . '/../includes/functions.php')) {
    require_once __DIR__ . '/../includes/functions.php';
} elseif (file_exists('includes/functions.php')) {
    require_once 'includes/functions.php';
} elseif (file_exists('functions.php')) {
    require_once 'functions.php';
}

if (file_exists(__DIR__ . '/stripe_payment.php')) {
    require_once __DIR__ . '/stripe_payment.php';
} elseif (file_exists(__DIR__ . '/../includes/stripe_payment.php')) {
    require_once __DIR__ . '/../includes/stripe_payment.php';
} elseif (file_exists('includes/stripe_payment.php')) {
    require_once 'includes/stripe_payment.php';
} elseif (file_exists('stripe_payment.php')) {
    require_once 'stripe_payment.php';
}

if (!function_exists('createCheckoutSession')) {
    function createCheckoutSession($amount, $identifier, $userId, $state = null, $reportType = 'ppsr') {
        global $conn;
        
        if (!defined('STRIPE_SECRET_KEY')) {
            if (function_exists('getSettingValue')) {
                $stripeSecretKey = getSettingValue('stripe_secret_key', '');
                define('STRIPE_SECRET_KEY', $stripeSecretKey);
            } else {
                define('STRIPE_SECRET_KEY', '');
            }
        }
        
        if (!defined('SITE_URL')) {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
            $host = $_SERVER['HTTP_HOST'];
            define('SITE_URL', $protocol . $host);
        }
        
        $secretKey = STRIPE_SECRET_KEY;
        
        if (empty($secretKey)) {
            return [
                'success' => false,
                'error' => 'Stripe API key not configured. Please set it in the admin settings panel.'
            ];
        }
        
        $amountInCents = (int)($amount * 100);
        $searchReference = 'search_' . time() . '_' . mt_rand(1000, 9999);
        
        $productName = ($reportType === 'car_history') ? 'Car History Report' : 'PPSR Certificate';
        $productDesc = ($reportType === 'car_history') 
            ? 'Comprehensive vehicle history report for: ' . $identifier
            : 'PPSR certificate for vehicle: ' . $identifier;
        
        $data = [
            'payment_method_types[]' => 'card',
            'line_items[0][price_data][currency]' => 'aud',
            'line_items[0][price_data][product_data][name]' => $productName,
            'line_items[0][price_data][product_data][description]' => $productDesc,
            'line_items[0][price_data][unit_amount]' => $amountInCents,
            'line_items[0][quantity]' => 1,
            'mode' => 'payment',
            'success_url' => SITE_URL . '/payment_success.php?session_id={CHECKOUT_SESSION_ID}&reference=' . $searchReference . '&report_type=' . $reportType,
            'cancel_url' => SITE_URL . '/index.php?page=search&cancel=true',
            'metadata[identifier]' => $identifier,
            'metadata[user_id]' => $userId ? $userId : 'guest',
            'metadata[reference]' => $searchReference,
            'metadata[report_type]' => $reportType
        ];
        
        if ($state) {
            $data['metadata[state]'] = $state;
        }
        
        $ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $secretKey,
            'Content-Type: application/x-www-form-urlencoded',
        ]);
        
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        curl_close($ch);
        
        if ($error) {
            error_log("Stripe API Error: " . $error);
            return [
                'success' => false,
                'error' => 'Error communicating with Stripe: ' . $error
            ];
        }
        
        $result = json_decode($response, true);
        
        if ($statusCode != 200) {
            error_log("Stripe API Error: " . print_r($result, true));
            return [
                'success' => false,
                'error' => isset($result['error']['message']) ? $result['error']['message'] : 'Unknown error'
            ];
        }
        
        try {
            if ($userId) {
                $stmt = $conn->prepare("INSERT INTO payments (user_id, payment_method, amount, transaction_id, status, reference) VALUES (?, 'stripe', ?, ?, 'pending', ?)");
                $stmt->bind_param("idss", $userId, $amount, $result['id'], $searchReference);
            } else {
                $stmt = $conn->prepare("INSERT INTO payments (payment_method, amount, transaction_id, status, reference) VALUES ('stripe', ?, ?, 'pending', ?)");
                $stmt->bind_param("dss", $amount, $result['id'], $searchReference);
            }
            
            $stmt->execute();
            $paymentId = $stmt->insert_id;
        } catch (Exception $e) {
            error_log("Database error: " . $e->getMessage());
            $paymentId = 0;
        }
        
        $_SESSION['search_reference'] = $searchReference;
        $_SESSION['search_identifier'] = $identifier;
        $_SESSION['payment_id'] = $paymentId;
        
        return [
            'success' => true,
            'payment_id' => $paymentId,
            'checkout_url' => $result['url'],
            'session_id' => $result['id']
        ];
    }
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$identifier = isset($_SESSION['search_identifier']) ? $_SESSION['search_identifier'] : '';
$state = isset($_SESSION['search_state']) ? $_SESSION['search_state'] : '';
$isVin = isset($_SESSION['search_is_vin']) ? $_SESSION['search_is_vin'] : false;

if (empty($identifier) && isset($_GET['identifier'])) {
    $identifier = sanitizeInput($_GET['identifier']);
    $state = isset($_GET['state']) ? sanitizeInput($_GET['state']) : '';
    $isVin = (strlen($identifier) == 17 && preg_match('/^[A-HJ-NPR-Z0-9]{17}$/i', $identifier));
    
    $_SESSION['search_identifier'] = $identifier;
    $_SESSION['search_state'] = $state;
    $_SESSION['search_is_vin'] = $isVin;
}

if (empty($identifier)) {
    header('Location: index.php?page=search&error=identifier_not_found');
    exit;
}

$searchFee = 25.00; // Default value
$carHistoryFee = 39.95; // Default value for car history report

try {
    $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = 'search_fee'");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $searchFee = floatval($row['setting_value']);
        }
    }
} catch (Exception $e) {
    error_log("Error querying search_fee with setting_key: " . $e->getMessage());
    
    try {
        $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_name = 'search_fee'");
        if ($stmt) {
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $searchFee = floatval($row['setting_value']);
            }
        }
    } catch (Exception $e) {
        error_log("Error querying search_fee with setting_name: " . $e->getMessage());
    }
}

try {
    $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = 'car_history_fee'");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $carHistoryFee = floatval($row['setting_value']);
        }
    }
} catch (Exception $e) {
    error_log("Error querying car_history_fee: " . $e->getMessage());
}

$vehicleData = [
    'make' => 'LEXUS',
    'model' => 'RX',
    'year' => '2020',
    'vin' => $isVin ? $identifier : 'JTJHA31U300XXXXXX',
    'registration' => $isVin ? 'ATE65L' : $identifier,
    'state' => $state
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report_type'])) {
    $reportType = sanitizeInput($_POST['report_type']);
    $fee = ($reportType === 'car_history') ? $carHistoryFee : $searchFee;
    
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    $_SESSION['report_type'] = $reportType;
    
    $checkoutResult = createCheckoutSession($fee, $identifier, $userId, $isVin ? null : $state, $reportType);
    
    if ($checkoutResult['success']) {
        header('Location: ' . $checkoutResult['checkout_url']);
        exit;
    } else {
        $error = "Payment processing error: " . $checkoutResult['error'];
    }
}
?>

<div class="container">
    <div class="search-options-container" style="max-width: 900px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #0066cc; margin-bottom: 20px; font-size: 32px;">Information is available for your vehicle</h1>
        <p style="font-size: 18px; color: #555; margin-bottom: 30px;">Follow the simple steps below to purchase your report</p>
        
        <!-- Vehicle Information Box -->
        <div class="vehicle-info-container" style="background-color: #f9f9f9; border: 1px solid #eee; border-radius: 5px; padding: 20px; margin-bottom: 30px; position: relative;">
            <!-- Loading indicator (hidden by default) -->
            <div class="loading-indicator" style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255,255,255,0.7); border-radius: 5px; justify-content: center; align-items: center;">
                <div style="text-align: center;">
                    <div class="spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #0066cc; border-radius: 50%; width: 30px; height: 30px; animation: spin 1s linear infinite; margin: 0 auto;"></div>
                    <p style="margin-top: 10px; color: #0066cc;">Loading vehicle information...</p>
                </div>
            </div>
            
            <div style="display: flex; flex-direction: column;">
                <div style="margin-bottom: 10px;">
                    <span style="color: #0066cc; margin-right: 10px;">✓</span>
                    <strong>Registration/State:</strong> 
                    <span id="registration-state"><?php echo htmlspecialchars($vehicleData['registration']); ?>/<?php echo htmlspecialchars($vehicleData['state']); ?></span>
                    <a href="index.php?page=search" style="color: #0066cc; margin-left: 10px; text-decoration: none;">edit ›</a>
                </div>
                
                <div style="margin-bottom: 10px;">
                    <span style="color: #0066cc; margin-right: 10px;">✓</span>
                    <strong>VIN:</strong> <span id="vehicle-vin"><?php echo htmlspecialchars($vehicleData['vin']); ?></span>
                </div>
                
                <div>
                    <strong>Vehicle:</strong> <span id="vehicle-make-model"><?php echo htmlspecialchars($vehicleData['make'] . ' ' . $vehicleData['model']); ?></span>
                </div>
            </div>
        </div>
        
        <style>
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            
            .vehicle-info-container.loading .loading-indicator {
                display: flex;
            }
        </style>
        
        <!-- Step 1: Select a report -->
        <div style="margin-bottom: 40px;">
            <div style="display: flex; align-items: center; margin-bottom: 20px;">
                <div style="background-color: #0066cc; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: bold; margin-right: 15px;">1</div>
                <h2 style="font-size: 24px; margin: 0;">Select a report</h2>
            </div>
            
            <form method="post" action="">
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <!-- Report Options -->
                    <div style="display: flex; border: 1px solid #eee; border-radius: 5px; overflow: hidden;">
                        <!-- PPSR Certificate Option -->
                        <div style="flex: 1; background-color: #888; color: white; padding: 20px; text-align: center;">
                            <h3 style="font-size: 22px; margin-bottom: 20px;">PPSR CERTIFICATE</h3>
                            <button type="button" onclick="selectReport('ppsr')" id="ppsr-select-btn" style="background-color: #4CAF50; border: none; color: white; padding: 10px 20px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; margin: 4px 2px; cursor: pointer; border-radius: 4px; width: 100%;">Select report</button>
                            
                            <div style="margin-top: 30px; text-align: left;">
                                <div style="margin-bottom: 10px;"><span style="color: #4CAF50; margin-right: 10px;">✓</span> PPSR certificate</div>
                                <div style="margin-bottom: 10px;"><span style="color: #4CAF50; margin-right: 10px;">✓</span> Stolen check</div>
                                <div style="margin-bottom: 10px;"><span style="color: #4CAF50; margin-right: 10px;">✓</span> Written-off check</div>
                                <div style="margin-bottom: 10px;"><span style="color: #4CAF50; margin-right: 10px;">✓</span> Finance check</div>
                                <div style="margin-bottom: 10px;"><span style="color: #4CAF50; margin-right: 10px;">✓</span> Registration details</div>
                            </div>
                        </div>
                        
                        <!-- Car History Report Option -->
                        <div style="flex: 1; background-color: #f5f5f5; padding: 20px; text-align: center; position: relative;">
                            <div style="position: absolute; top: 10px; right: 10px; background-color: #0066cc; color: white; padding: 5px 10px; border-radius: 20px; font-size: 14px;">Best Value</div>
                            
                            <h3 style="font-size: 22px; margin-bottom: 20px; color: #0066cc;">CARHISTORY REPORT</h3>
                            <button type="button" onclick="selectReport('car_history')" id="car-history-select-btn" style="background-color: #0066cc; border: none; color: white; padding: 10px 20px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; margin: 4px 2px; cursor: pointer; border-radius: 4px; width: 100%;">
                                <span id="car-history-btn-text">Selected</span>
                            </button>
                            
                            <div style="margin-top: 30px; text-align: left; color: #333;">
                                <div style="margin-bottom: 10px;"><span style="color: #0066cc; margin-right: 10px;">✓</span> PPSR certificate</div>
                                <div style="margin-bottom: 10px;"><span style="color: #0066cc; margin-right: 10px;">✓</span> Stolen check</div>
                                <div style="margin-bottom: 10px;"><span style="color: #0066cc; margin-right: 10px;">✓</span> Written-off check</div>
                                <div style="margin-bottom: 10px;"><span style="color: #0066cc; margin-right: 10px;">✓</span> Finance check</div>
                                <div style="margin-bottom: 10px;"><span style="color: #0066cc; margin-right: 10px;">✓</span> VIN check</div>
                                <div style="margin-bottom: 10px;"><span style="color: #0066cc; margin-right: 10px;">✓</span> Odometer check</div>
                                <div style="margin-bottom: 10px;"><span style="color: #0066cc; margin-right: 10px;">✓</span> Registration details</div>
                                <div style="margin-bottom: 10px;"><span style="color: #0066cc; margin-right: 10px;">✓</span> First sale information</div>
                                <div style="margin-bottom: 10px;"><span style="color: #0066cc; margin-right: 10px;">✓</span> Vehicle valuation</div>
                                <div style="margin-bottom: 10px;"><span style="color: #0066cc; margin-right: 10px;">✓</span> Price/odometer comparison</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 2: Payment Option -->
                    <div style="margin-top: 30px;">
                        <div style="display: flex; align-items: center; margin-bottom: 20px;">
                            <div style="background-color: #0066cc; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: bold; margin-right: 15px;">2</div>
                            <h2 style="font-size: 24px; margin: 0;">Please select your payment option</h2>
                        </div>
                        
                        <div style="display: flex; gap: 20px; margin-top: 20px;">
                            <button type="submit" id="submit-btn" style="background-color: #0066cc; border: none; color: white; padding: 15px 30px; text-align: center; text-decoration: none; display: inline-block; font-size: 18px; margin: 4px 2px; cursor: pointer; border-radius: 4px; flex: 1;">
                                Pay with Card
                            </button>
                        </div>
                        
                        <input type="hidden" name="report_type" id="report_type" value="car_history">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function selectReport(type) {
    document.getElementById('report_type').value = type;
    
    if (type === 'ppsr') {
        document.getElementById('ppsr-select-btn').innerHTML = 'Selected';
        document.getElementById('ppsr-select-btn').style.backgroundColor = '#4CAF50';
        document.getElementById('car-history-select-btn').innerHTML = 'Select report';
        document.getElementById('car-history-select-btn').style.backgroundColor = '#0066cc';
    } else {
        document.getElementById('car-history-select-btn').innerHTML = 'Selected';
        document.getElementById('car-history-select-btn').style.backgroundColor = '#0066cc';
        document.getElementById('ppsr-select-btn').innerHTML = 'Select report';
        document.getElementById('ppsr-select-btn').style.backgroundColor = '#4CAF50';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    selectReport('car_history');
});
</script>

<!-- Include the vehicle information updater script -->
<script src="js/vehicle-info-updater.js"></script>
