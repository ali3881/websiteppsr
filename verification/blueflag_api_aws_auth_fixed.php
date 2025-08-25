<?php
/**
 * BlueFlag API – simple sandbox test script
 *
 * Drop this file on your server (e.g. https://ppsrsecuritycheck.com.au/blueflag_api_aws_auth_fixed.php)
 * and visit it with an optional `vin` query‑string, e.g.
 *   blueflag_api_aws_auth_fixed.php?vin=KMHH351EMKU00TEST
 *
 * It calls the VIN decoder endpoint using *only* the API‑key header
 * (no AWS Signature v4) – the method BlueFlag documents.
 *
 * When the call succeeds you’ll see the JSON response; if it fails you’ll get
 * the HTTP status and any cURL error so you can diagnose further.
 */

/* ------------------------------------------------------------------------
   Configuration
   -------------------------------------------------------------------- */
$apiKey  = 'secret_SANDBOX_ReWePO37E71NISMvrnFX31tuWQdCZAJG9omwV815_o-Q8AAh6UG6'; // TODO: replace with your LIVE key in production
$baseUrl = 'https://sandbox.blueflag.com.au';                                       // Use https://api.blueflag.com.au for live

/* ------------------------------------------------------------------------
   Build request
   -------------------------------------------------------------------- */
$vin = isset($_GET['vin']) ? trim($_GET['vin']) : 'KMHH351EMKU00TEST';
$endpoint = '/vin_decoder?vin=' . urlencode($vin);
$url = $baseUrl . $endpoint;

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_HTTPHEADER     => [
        'Authorization: ' . $apiKey,
        'Accept: application/json'
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT        => 30,
]);

$responseBody = curl_exec($ch);
$httpCode     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError    = curl_error($ch);
curl_close($ch);

/* ------------------------------------------------------------------------
   Output result – always JSON so it’s easy to read in browser or Postman
   -------------------------------------------------------------------- */
header('Content-Type: application/json');

echo json_encode([
    'request' => [
        'url'         => $url,
        'method'      => 'GET',
        'headers'     => ['Authorization: **redacted**', 'Accept: application/json'],
    ],
    'response' => [
        'http_code'   => $httpCode,
        'body_json'   => json_decode($responseBody, true),
        'raw_body'    => $responseBody,
        'curl_error'  => $curlError,
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>