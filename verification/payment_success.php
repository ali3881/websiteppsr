<?php
/**
 * Payment Success Handler - BlueFlag API Version
 * 
 * This file handles the redirect back from Stripe after a successful payment.
 * It verifies the payment and uses the BlueFlag API to fetch vehicle information.
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

define('ROOT_PATH', realpath(__DIR__));

function logDebug($message) {
    error_log("[PAYMENT_SUCCESS] " . $message);
}

logDebug("Payment success page accessed with params: " . json_encode($_GET));

$configIncluded = false;
$possibleConfigPaths = [
    ROOT_PATH . '/includes/config.php',
    ROOT_PATH . '/config.php',
    __DIR__ . '/includes/config.php',
    __DIR__ . '/config.php'
];

foreach ($possibleConfigPaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $configIncluded = true;
        logDebug("Config included from: $path");
        break;
    }
}

if (!$configIncluded) {
    logDebug("Config file not found");
    echo "Configuration error. Please contact support.";
    exit;
}

$functionsIncluded = false;
$possibleFunctionsPaths = [
    ROOT_PATH . '/includes/functions.php',
    ROOT_PATH . '/functions.php',
    __DIR__ . '/includes/functions.php',
    __DIR__ . '/functions.php'
];

foreach ($possibleFunctionsPaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $functionsIncluded = true;
        logDebug("Functions included from: $path");
        break;
    }
}

if (!function_exists('sanitizeInput')) {
    function sanitizeInput($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
    logDebug("sanitizeInput function defined locally");
}

if (!isset($_GET['session_id'])) {
    logDebug("Missing session_id parameter");
    header('Location: index.php?page=search&error=missing_session_id');
    exit;
}

$sessionId = sanitizeInput($_GET['session_id']);
$reference = isset($_GET['reference']) ? sanitizeInput($_GET['reference']) : null;

logDebug("Processing payment with session_id: $sessionId, reference: $reference");

$stripeIncluded = false;
$possibleStripePaths = [
    ROOT_PATH . '/includes/stripe-php/init.php',
    ROOT_PATH . '/stripe-php/init.php',
    ROOT_PATH . '/vendor/stripe/stripe-php/init.php',
    __DIR__ . '/includes/stripe-php/init.php',
    __DIR__ . '/stripe-php/init.php',
    __DIR__ . '/vendor/stripe/stripe-php/init.php'
];

foreach ($possibleStripePaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $stripeIncluded = true;
        logDebug("Stripe library included from: $path");
        break;
    }
}

if (!$stripeIncluded) {
    logDebug("Stripe library not found");
    
    $stripePaymentPath = ROOT_PATH . '/includes/stripe_payment.php';
    if (file_exists($stripePaymentPath)) {
        require_once $stripePaymentPath;
        logDebug("Included stripe_payment.php instead");
    } else {
        $stripePaymentPath = __DIR__ . '/includes/stripe_payment.php';
        if (file_exists($stripePaymentPath)) {
            require_once $stripePaymentPath;
            logDebug("Included stripe_payment.php from current directory");
        } else {
            logDebug("Neither Stripe library nor stripe_payment.php found");
            echo "Payment processing error. Please contact support.";
            exit;
        }
    }
}

$stripeSecretKey = null;

if (defined('STRIPE_SECRET_KEY')) {
    $stripeSecretKey = STRIPE_SECRET_KEY;
    logDebug("Using STRIPE_SECRET_KEY constant");
} elseif (isset($stripe_secret_key)) {
    $stripeSecretKey = $stripe_secret_key;
    logDebug("Using stripe_secret_key variable");
} else {
    try {
        $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = 'stripe_secret_key'");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stripeSecretKey = $row['setting_value'];
            logDebug("Using stripe_secret_key from database");
        }
    } catch (Exception $e) {
        logDebug("Error retrieving stripe_secret_key from database: " . $e->getMessage());
    }
}

if (!$stripeSecretKey) {
    logDebug("Stripe secret key not found");
    echo "Payment configuration error. Please contact support.";
    exit;
}

try {
    \Stripe\Stripe::setApiKey($stripeSecretKey);
    $session = \Stripe\Checkout\Session::retrieve($sessionId);
    
    if (!$session) {
        logDebug("Session not found: $sessionId");
        header('Location: index.php?page=search&error=session_not_found');
        exit;
    }
    
    logDebug("Session retrieved: " . json_encode($session));
    
    if ($session->payment_status !== 'paid') {
        logDebug("Payment not completed: " . $session->payment_status);
        header('Location: index.php?page=search&error=payment_not_completed');
        exit;
    }
    
    logDebug("Payment completed successfully");
    
    $metadata = $session->metadata;
    $identifier = isset($metadata->identifier) ? $metadata->identifier : null;
    $searchType = isset($metadata->search_type) ? $metadata->search_type : null;
    $state = isset($metadata->state) ? $metadata->state : null;
    
    if (!$identifier) {
        logDebug("Identifier not found in session metadata");
        header('Location: index.php?page=search&error=identifier_not_found');
        exit;
    }
    
    logDebug("Search identifier: $identifier, type: $searchType, state: $state");
    
    $blueFlagClientIncluded = false;
    $possibleBlueFlagClientPaths = [
        ROOT_PATH . '/includes/blueflag_client.php',
        ROOT_PATH . '/blueflag_client.php',
        __DIR__ . '/includes/blueflag_client.php',
        __DIR__ . '/blueflag_client.php'
    ];
    
    foreach ($possibleBlueFlagClientPaths as $path) {
        if (file_exists($path)) {
            require_once $path;
            $blueFlagClientIncluded = true;
            logDebug("BlueFlag API client included from: $path");
            break;
        }
    }
    
    if (!$blueFlagClientIncluded) {
        logDebug("BlueFlag API client not found");
        echo "Search processing error. Please contact support.";
        exit;
    }
    
    $searchResult = null;
    
    if ($searchType === 'vin') {
        logDebug("Performing VIN search for: $identifier");
        $searchResult = searchPpsrByVin($identifier);
    } elseif ($searchType === 'rego') {
        logDebug("Performing registration search for: $identifier, state: $state");
        $searchResult = searchPpsrByRego($identifier, $state);
    } else {
        logDebug("Unknown search type: $searchType");
        header('Location: index.php?page=search&error=unknown_search_type');
        exit;
    }
    
    logDebug("Search result: " . json_encode($searchResult));
    
    $searchId = null;
    
    try {
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
        logDebug("Using user_id: " . $userId);
        
        $result = json_encode($searchResult);
        $paymentId = crc32($session->id);
        $paymentAmount = $session->amount_total / 100; // Convert from cents to dollars
        logDebug("Converted payment ID to integer: " . $paymentId);
        
        $tableExists = false;
        $columns = [];
        
        $tables = $conn->query("SHOW TABLES LIKE 'searches'");
        if ($tables && $tables->num_rows > 0) {
            $tableExists = true;
            $columnsResult = $conn->query("SHOW COLUMNS FROM searches");
            while ($column = $columnsResult->fetch_assoc()) {
                $columns[] = $column['Field'];
            }
        }
        
        if ($tableExists) {
            logDebug("Searches table exists with columns: " . implode(', ', $columns));
            
            if (in_array('identifier', $columns) && in_array('result', $columns)) {
                $sql = "INSERT INTO searches (";
                $placeholders = "";
                $types = "";
                $values = [];
                
                if (in_array('user_id', $columns)) {
                    $sql .= "user_id, ";
                    $placeholders .= "?, ";
                    $types .= "i";
                    $values[] = &$userId;
                }
                
                $sql .= "identifier, ";
                $placeholders .= "?, ";
                $types .= "s";
                $values[] = &$identifier;
                
                if (in_array('search_type', $columns)) {
                    $sql .= "search_type, ";
                    $placeholders .= "?, ";
                    $types .= "s";
                    $values[] = &$searchType;
                }
                
                if (in_array('state', $columns) && $state) {
                    $sql .= "state, ";
                    $placeholders .= "?, ";
                    $types .= "s";
                    $values[] = &$state;
                }
                
                $sql .= "result, ";
                $placeholders .= "?, ";
                $types .= "s";
                $values[] = &$result;
                
                if (in_array('payment_id', $columns)) {
                    $sql .= "payment_id, ";
                    $placeholders .= "?, ";
                    $types .= "i"; // Integer for payment_id
                    $values[] = &$paymentId;
                }
                
                if (in_array('payment_amount', $columns)) {
                    $sql .= "payment_amount, ";
                    $placeholders .= "?, ";
                    $types .= "d";
                    $values[] = &$paymentAmount;
                }
                
                if (in_array('created_at', $columns)) {
                    $sql .= "created_at, ";
                    $placeholders .= "NOW(), ";
                }
                
                $sql = rtrim($sql, ", ") . ") VALUES (" . rtrim($placeholders, ", ") . ")";
                
                logDebug("SQL: $sql");
                logDebug("Types: $types");
                
                $stmt = $conn->prepare($sql);
                
                if ($stmt) {
                    if (!empty($values)) {
                        $stmt->bind_param($types, ...$values);
                    }
                    
                    $stmt->execute();
                    $searchId = $stmt->insert_id;
                    logDebug("Search recorded with ID: $searchId");
                    
                    if (function_exists('generatePdfReport') && function_exists('generateHtmlReport')) {
                        $pdfReport = generatePdfReport($searchResult, $identifier, $searchId);
                        $htmlReport = generateHtmlReport($searchResult, $identifier, $searchId);
                        
                        if (in_array('pdf_report', $columns) && in_array('html_report', $columns)) {
                            $stmt = $conn->prepare("UPDATE searches SET pdf_report = ?, html_report = ? WHERE id = ?");
                            $stmt->bind_param("ssi", $pdfReport, $htmlReport, $searchId);
                            $stmt->execute();
                            logDebug("Reports generated and saved");
                        }
                    } else {
                        logDebug("Report generation functions not found");
                    }
                } else {
                    logDebug("Failed to prepare search insert statement");
                }
            } else {
                logDebug("No matching columns found in searches table");
            }
        } else {
            logDebug("Searches table not found");
        }
    } catch (Exception $e) {
        logDebug("Error recording search: " . $e->getMessage());
    }
    
    $_SESSION['search_result'] = $searchResult;
    $_SESSION['search_identifier'] = $identifier;
    if ($state) {
        $_SESSION['search_state'] = $state;
    }
    
    logDebug("Preparing to redirect to search results page");
    
    $reportsDir = ROOT_PATH . '/reports';
    if (!file_exists($reportsDir)) {
        mkdir($reportsDir, 0755, true);
        logDebug("Created reports directory: $reportsDir");
    }
    
    $searchResultsFound = false;
    
    $searchResultsPath = ROOT_PATH . '/includes/search_results.php';
    if (file_exists($searchResultsPath)) {
        logDebug("Redirecting to search_results.php in includes directory");
        if ($searchId) {
            header('Location: index.php?page=search_results&id=' . $searchId);
        } else {
            header('Location: index.php?page=search_results');
        }
        $searchResultsFound = true;
        exit;
    }
    
    $searchResultsPath = ROOT_PATH . '/search_results.php';
    if (file_exists($searchResultsPath)) {
        logDebug("Redirecting to search_results.php in root directory");
        if ($searchId) {
            header('Location: search_results.php?id=' . $searchId);
        } else {
            header('Location: search_results.php');
        }
        $searchResultsFound = true;
        exit;
    }
    
    $resultsPath = ROOT_PATH . '/includes/results.php';
    if (file_exists($resultsPath)) {
        logDebug("Redirecting to results.php in includes directory");
        if ($searchId) {
            header('Location: index.php?page=results&id=' . $searchId);
        } else {
            header('Location: index.php?page=results');
        }
        $searchResultsFound = true;
        exit;
    }
    
    $resultsPath = ROOT_PATH . '/results.php';
    if (file_exists($resultsPath)) {
        logDebug("Redirecting to results.php in root directory");
        if ($searchId) {
            header('Location: results.php?id=' . $searchId);
        } else {
            header('Location: results.php');
        }
        $searchResultsFound = true;
        exit;
    }
    
    $reportPath = ROOT_PATH . '/includes/report.php';
    if (file_exists($reportPath)) {
        logDebug("Redirecting to report.php in includes directory");
        if ($searchId) {
            header('Location: index.php?page=report&id=' . $searchId);
        } else {
            header('Location: index.php?page=report');
        }
        $searchResultsFound = true;
        exit;
    }
    
    $reportPath = ROOT_PATH . '/report.php';
    if (file_exists($reportPath)) {
        logDebug("Redirecting to report.php in root directory");
        if ($searchId) {
            header('Location: report.php?id=' . $searchId);
        } else {
            header('Location: report.php');
        }
        $searchResultsFound = true;
        exit;
    }
    
    if (!$searchResultsFound) {
        if (isset($_SESSION['user_id'])) {
            logDebug("No specific results page found, redirecting to dashboard");
            header('Location: index.php?page=dashboard');
        } else {
            logDebug("No suitable results page found, redirecting to home page with success parameter");
            header('Location: index.php?payment_success=true&search_id=' . ($searchId ? $searchId : 'unknown'));
        }
        exit;
    }
    
} catch (Exception $e) {
    logDebug("Error processing payment: " . $e->getMessage());
    header('Location: index.php?page=search&error=payment_processing_error');
    exit;
}
?>
