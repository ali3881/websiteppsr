<?php
header('Content-Type: application/json');

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
$state = $input['state'] ?? '';
$identifier = $input['identifier'] ?? '';

// Validate input
if (!$state || !$identifier) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

// PPSR credentials
$accountNumber = '130040219';
$username = 'pps959';
$password = '7V9RDKXHMWCR';

// TODO: Replace this with real PPSR API URL and payload structure
$apiUrl = 'https://example-ppsr.gov.au/api/lookup'; // ← replace with real PPSR endpoint

// Example POST payload (adjust to match PPSR API requirements)
$postFields = [
    'accountNumber' => $accountNumber,
    'username' => $username,
    'password' => $password,
    'state' => $state,
    'identifier' => $identifier
];

// Perform cURL request
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postFields));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

// Handle response
if ($error) {
    echo json_encode(['success' => false, 'message' => 'cURL Error: ' . $error]);
    exit;
}

// Simulate decoded API response (Replace with real parsing logic)
$decoded = json_decode($response, true);

// For demo purposes, simulate a successful structure
$demoResponse = [
    'success' => true,
    'registrationNumber' => $identifier,
    'state' => $state,
    'encumbered' => rand(0, 1),
    'writtenOff' => rand(0, 1),
    'stolen' => rand(0, 1),
    'details' => [
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year' => '2018',
        'vin' => 'JT2BF22K1W0123456'
    ]
];

echo json_encode($demoResponse);
?>