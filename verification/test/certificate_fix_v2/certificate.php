<?php
/**
 * Download Certificate Page
 * 
 * This file handles the downloading of PPSR certificates from the InfoAgent API.
 */

require_once 'includes/config.php';
require_once 'includes/api_client.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

ini_set('display_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/certificate_errors.log');

if (!isset($_GET['transaction_id']) || empty($_GET['transaction_id'])) {
    error_log("Certificate download failed: Missing transaction_id parameter");
    header('Location: index.php?error=missing_transaction_id');
    exit;
}

$transactionId = $_GET['transaction_id'];
$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

error_log("Certificate request for transaction ID: $transactionId, User ID: " . ($userId ?: 'guest'));

$result = getPpsrCertificate($transactionId, $userId);

if ($result['success']) {
    $filepath = $result['filepath'];
    
    if (file_exists($filepath)) {
        error_log("Certificate found at: $filepath");
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="ppsr_certificate_' . $transactionId . '.pdf"');
        header('Content-Length: ' . filesize($filepath));
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        readfile($filepath);
        exit;
    } else {
        error_log("Certificate file not found: $filepath");
        header('Location: index.php?error=certificate_not_found&transaction_id=' . urlencode($transactionId));
        exit;
    }
} else {
    error_log("Certificate error: " . $result['error']);
    header('Location: index.php?error=certificate_error&message=' . urlencode($result['error']));
    exit;
}
?>
