<?php
// Set your secret key
$secretKey = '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';

// Get the data from the frontend
$input = json_decode(file_get_contents('php://input'), true);
$priceId = $input['priceId'] ?? 'price_ppsr';
$state = $input['state'] ?? '';
$identifier = $input['identifier'] ?? '';
/*$redirect_url = "https://ppsrsecuritycheck.com.au/verification/index.php?page=search&session_id=" . urlencode($session_id) . "&state=" . urlencode($state) . "&identifier=" . urlencode($identifier);*/
// Create the checkout session
$data = [
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'aud',
            'product_data' => [
                'name' => 'PPSR Vehicle Report',
                'description' => "Report for $identifier ($state)"
            ],
            'unit_amount' => 699, // $24.95 in cents
        ],
        'quantity' => 1,
    ]],
    'mode' => 'payment',
    'success_url' => 'https://ppsrsecuritycheck.com.au/verification/index.php?page=search&session_id={CHECKOUT_SESSION_ID}&state=' . urlencode($state) . '&identifier=' . urlencode($identifier),
    'cancel_url' => 'http://' . $_SERVER['HTTP_HOST'] . '/cancel.php?state=' . urlencode($state) . '&identifier=' . urlencode($identifier),
    'metadata' => [
        'state' => $state,
        'identifier' => $identifier
    ]
];

// Initialize cURL
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, 'https://api.stripe.com/v1/checkout/sessions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_USERPWD, $secretKey . ':');

$headers = array();
$headers[] = 'Content-Type: application/x-www-form-urlencoded';
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$result = curl_exec($ch);
if (curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
}
curl_close($ch);

// Return the session ID to the frontend
$response = json_decode($result, true);
header('Content-Type: application/json');
echo json_encode(['id' => $response['id']]);
?>