<?php
/**
 * Download Certificate Page
 * 
 * This file handles the downloading of PPSR certificates from the InfoAgent API.
 */

require_once 'includes/config.php';
require_once 'includes/infoagent_api_client.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_GET['transaction_id']) || empty($_GET['transaction_id'])) {
    header('Location: index.php?error=missing_transaction_id');
    exit;
}

$transactionId = $_GET['transaction_id'];
$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

$result = getPpsrCertificate($transactionId, $userId);

if ($result['success']) {
    $filepath = $result['filepath'];
    
    if (file_exists($filepath)) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="ppsr_certificate_' . $transactionId . '.pdf"');
        header('Content-Length: ' . filesize($filepath));
        
        readfile($filepath);
        exit;
    } else {
        header('Location: index.php?error=certificate_not_found');
        exit;
    }
} else {
    header('Location: index.php?error=certificate_error&message=' . urlencode($result['error']));
    exit;
}
?>
