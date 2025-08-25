<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ob_start();

try {
    define('BLUEFLAG_API_SANDBOX_URL', 'https://sandbox.blueflag.com.au');
    define('BLUEFLAG_API_SANDBOX_KEY', 'secret_SANDBOX_ReWePO37E71NISMvrnFX31tuWQdCZAJG9omwV815_o-Q8AAh6UG6');
    define('USE_MOCK_DATA', false); // Set to false to use real API calls
    
    /**
     * Generate AWS Signature Version 4 authentication headers for BlueFlag API
     * 
     * @param string $method HTTP method (GET, POST)
     * @param string $endpoint API endpoint
     * @param array $data Request data
     * @return array Headers array
     */
    function generateAwsAuthHeaders($method, $endpoint, $data = []) {
        $apiKey = BLUEFLAG_API_SANDBOX_KEY;
        $host = parse_url(BLUEFLAG_API_SANDBOX_URL, PHP_URL_HOST);
        $region = 'ap-southeast-2'; // AWS region for Australia
        $service = 'execute-api';   // AWS API Gateway service
        
        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');
        
        $method = strtoupper($method);
        $canonicalUri = "/api/v1" . $endpoint;
        $canonicalQueryString = '';
        
        $requestBody = empty($data) ? '' : json_encode($data);
        $payloadHash = hash('sha256', $requestBody);
        
        $canonicalHeaders = "content-type:application/json\n" .
                           "host:" . $host . "\n" .
                           "x-amz-date:" . $amzDate . "\n";
        
        $signedHeaders = "content-type;host;x-amz-date";
        
        $canonicalRequest = $method . "\n" .
                           $canonicalUri . "\n" .
                           $canonicalQueryString . "\n" .
                           $canonicalHeaders . "\n" .
                           $signedHeaders . "\n" .
                           $payloadHash;
        
        $algorithm = "AWS4-HMAC-SHA256";
        $credentialScope = $dateStamp . "/" . $region . "/" . $service . "/aws4_request";
        $stringToSign = $algorithm . "\n" .
                       $amzDate . "\n" .
                       $credentialScope . "\n" .
                       hash('sha256', $canonicalRequest);
        
        $keyParts = explode('_', $apiKey, 3);
        if (count($keyParts) !== 3) {
            throw new Exception("Invalid API key format");
        }
        $secretKey = $keyParts[2];
        
        $kSecret = 'AWS4' . $secretKey;
        $kDate = hash_hmac('sha256', $dateStamp, $kSecret, true);
        $kRegion = hash_hmac('sha256', $region, $kDate, true);
        $kService = hash_hmac('sha256', $service, $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
        $signature = hash_hmac('sha256', $stringToSign, $kSigning);
        
        $authorizationHeader = $algorithm . ' ' .
                              'Credential=' . $apiKey . '/' . $credentialScope . ', ' .
                              'SignedHeaders=' . $signedHeaders . ', ' .
                              'Signature=' . $signature;
        
        return [
            'Content-Type: application/json',
            'X-Amz-Date: ' . $amzDate,
            'Authorization: ' . $authorizationHeader
        ];
    }

    /**
     * Search PPSR by VIN
     * 
     * @param string $vin Vehicle Identification Number
     * @return array Search results
     */
    function searchPpsrByVin($vin) {
        if (USE_MOCK_DATA) {
            return getMockVinData($vin);
        }
        
        $results = [];
        $errors = [];
        $rawResponses = []; // Store raw API responses for debugging
        
        $vehicleDetails = callBlueFlagApi('POST', '/nevdis/vehicle_details', [
            'vin' => $vin
        ]);
        
        $rawResponses['vehicle_details'] = $vehicleDetails;
        
        if (!$vehicleDetails['success']) {
            $errors[] = 'Vehicle details: ' . $vehicleDetails['error'];
        } else {
            $results['vehicle'] = $vehicleDetails['data']['vehicle'] ?? [];
            $results['nevdis'] = $vehicleDetails['data'] ?? [];
        }
        
        $writtenOffCheck = callBlueFlagApi('POST', '/nevdis/written_off_vehicle', [
            'vin' => $vin
        ]);
        
        $rawResponses['written_off'] = $writtenOffCheck;
        
        if (!$writtenOffCheck['success']) {
            $errors[] = 'Written-off check: ' . $writtenOffCheck['error'];
        } else {
            $results['written_off'] = $writtenOffCheck['data'] ?? [];
        }
        
        $stolenCheck = callBlueFlagApi('POST', '/nevdis/stolen_check', [
            'vin' => $vin
        ]);
        
        $rawResponses['stolen'] = $stolenCheck;
        
        if (!$stolenCheck['success']) {
            $errors[] = 'Stolen check: ' . $stolenCheck['error'];
        } else {
            $results['stolen'] = $stolenCheck['data'] ?? [];
        }
        
        $buildCompliance = callBlueFlagApi('POST', '/nevdis/build_and_compliance', [
            'vin' => $vin
        ]);
        
        $rawResponses['build_compliance'] = $buildCompliance;
        
        if (!$buildCompliance['success']) {
            $errors[] = 'Build compliance: ' . $buildCompliance['error'];
        } else {
            $results['build_compliance'] = $buildCompliance['data'] ?? [];
        }
        
        $nevdisLookup = callBlueFlagApi('POST', '/nevdis/lookup', [
            'vin' => $vin
        ]);
        
        $rawResponses['nevdis_lookup'] = $nevdisLookup;
        
        if (!$nevdisLookup['success']) {
            $errors[] = 'NEVDIS lookup: ' . $nevdisLookup['error'];
        } else {
            $results['nevdis_lookup'] = $nevdisLookup['data'] ?? [];
        }
        
        $ppsrResults = callBlueFlagApi('POST', '/ppsr/search/vin', [
            'vin' => $vin
        ]);
        
        $rawResponses['ppsr_search'] = $ppsrResults;
        
        if (!$ppsrResults['success']) {
            $errors[] = 'PPSR search: ' . $ppsrResults['error'];
        } else {
            $results['ppsr'] = $ppsrResults['data'] ?? [];
            
            if (isset($ppsrResults['data']['search_number'])) {
                $ppsrDownload = callBlueFlagApi('POST', '/ppsr/download', [
                    'search_number' => $ppsrResults['data']['search_number']
                ]);
                
                $rawResponses['ppsr_download'] = $ppsrDownload;
                
                if (!$ppsrDownload['success']) {
                    $errors[] = 'PPSR download: ' . $ppsrDownload['error'];
                } else {
                    $results['ppsr_download'] = $ppsrDownload['data'] ?? [];
                }
            }
        }
        
        return [
            'success' => count($errors) === 0,
            'data' => $results,
            'errors' => $errors,
            'raw_responses' => $rawResponses // Include raw responses for debugging
        ];
    }

    /**
     * Search PPSR by registration plate
     * 
     * @param string $registration Registration plate number
     * @param string $state State/territory code (e.g., NSW, VIC)
     * @return array Search results
     */
    function searchPpsrByRegistration($registration, $state) {
        if (USE_MOCK_DATA) {
            return getMockRegistrationData($registration, $state);
        }
        
        $results = [];
        $errors = [];
        $rawResponses = []; // Store raw API responses for debugging
        
        $vehicleDetails = callBlueFlagApi('POST', '/nevdis/vehicle_details', [
            'registration' => $registration,
            'state' => $state
        ]);
        
        $rawResponses['vehicle_details'] = $vehicleDetails;
        
        if (!$vehicleDetails['success']) {
            $errors[] = 'Vehicle details: ' . $vehicleDetails['error'];
        } else {
            $results['vehicle'] = $vehicleDetails['data']['vehicle'] ?? [];
            $results['nevdis'] = $vehicleDetails['data'] ?? [];
            
            $vin = $vehicleDetails['data']['vehicle']['vin'] ?? null;
            
            if ($vin) {
                $writtenOffCheck = callBlueFlagApi('POST', '/nevdis/written_off_vehicle', [
                    'vin' => $vin
                ]);
                
                $rawResponses['written_off'] = $writtenOffCheck;
                
                if (!$writtenOffCheck['success']) {
                    $errors[] = 'Written-off check: ' . $writtenOffCheck['error'];
                } else {
                    $results['written_off'] = $writtenOffCheck['data'] ?? [];
                }
                
                $stolenCheck = callBlueFlagApi('POST', '/nevdis/stolen_check', [
                    'vin' => $vin
                ]);
                
                $rawResponses['stolen'] = $stolenCheck;
                
                if (!$stolenCheck['success']) {
                    $errors[] = 'Stolen check: ' . $stolenCheck['error'];
                } else {
                    $results['stolen'] = $stolenCheck['data'] ?? [];
                }
                
                $buildCompliance = callBlueFlagApi('POST', '/nevdis/build_and_compliance', [
                    'vin' => $vin
                ]);
                
                $rawResponses['build_compliance'] = $buildCompliance;
                
                if (!$buildCompliance['success']) {
                    $errors[] = 'Build compliance: ' . $buildCompliance['error'];
                } else {
                    $results['build_compliance'] = $buildCompliance['data'] ?? [];
                }
                
                $nevdisLookup = callBlueFlagApi('POST', '/nevdis/lookup', [
                    'vin' => $vin
                ]);
                
                $rawResponses['nevdis_lookup'] = $nevdisLookup;
                
                if (!$nevdisLookup['success']) {
                    $errors[] = 'NEVDIS lookup: ' . $nevdisLookup['error'];
                } else {
                    $results['nevdis_lookup'] = $nevdisLookup['data'] ?? [];
                }
                
                $ppsrResults = callBlueFlagApi('POST', '/ppsr/search/vin', [
                    'vin' => $vin
                ]);
                
                $rawResponses['ppsr_search'] = $ppsrResults;
                
                if (!$ppsrResults['success']) {
                    $errors[] = 'PPSR search: ' . $ppsrResults['error'];
                } else {
                    $results['ppsr'] = $ppsrResults['data'] ?? [];
                    
                    if (isset($ppsrResults['data']['search_number'])) {
                        $ppsrDownload = callBlueFlagApi('POST', '/ppsr/download', [
                            'search_number' => $ppsrResults['data']['search_number']
                        ]);
                        
                        $rawResponses['ppsr_download'] = $ppsrDownload;
                        
                        if (!$ppsrDownload['success']) {
                            $errors[] = 'PPSR download: ' . $ppsrDownload['error'];
                        } else {
                            $results['ppsr_download'] = $ppsrDownload['data'] ?? [];
                        }
                    }
                }
            } else {
                $errors[] = 'No VIN found in vehicle details';
            }
        }
        
        return [
            'success' => count($errors) === 0,
            'data' => $results,
            'errors' => $errors,
            'raw_responses' => $rawResponses // Include raw responses for debugging
        ];
    }

    /**
     * Call the BlueFlag API with AWS Signature Version 4 authentication
     * 
     * @param string $method HTTP method (GET, POST)
     * @param string $endpoint API endpoint
     * @param array $data Request data
     * @return array API response
     */
    function callBlueFlagApi($method, $endpoint, $data = []) {
        $apiUrl = BLUEFLAG_API_SANDBOX_URL . '/api/v1' . $endpoint;
        
        try {
            $headers = generateAwsAuthHeaders($method, $endpoint, $data);
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Authentication error: ' . $e->getMessage()
            ];
        }
        
        $ch = curl_init($apiUrl);
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        
        if ($method === 'POST' && !empty($data)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $verbose = fopen('php://temp', 'w+');
        curl_setopt($ch, CURLOPT_VERBOSE, true);
        curl_setopt($ch, CURLOPT_STDERR, $verbose);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $info = curl_getinfo($ch);
        
        rewind($verbose);
        $verboseLog = stream_get_contents($verbose);
        
        curl_close($ch);
        
        if ($error) {
            return [
                'success' => false,
                'error' => 'cURL Error: ' . $error,
                'verbose' => $verboseLog,
                'info' => $info
            ];
        }
        
        $result = json_decode($response, true);
        
        if ($statusCode != 200) {
            return [
                'success' => false,
                'error' => isset($result['message']) ? $result['message'] : 'Unknown API error (Status: ' . $statusCode . ')',
                'status_code' => $statusCode,
                'raw_response' => $response,
                'verbose' => $verboseLog,
                'info' => $info
            ];
        }
        
        return [
            'success' => true,
            'data' => $result,
            'status_code' => $statusCode,
            'verbose' => $verboseLog,
            'info' => $info
        ];
    }

    /**
     * Generate mock data for VIN search (only used if USE_MOCK_DATA is true)
     */
    function getMockVinData($vin) {
        return ['success' => true, 'data' => ['message' => 'Mock data not used - using real API calls']];
    }

    /**
     * Generate mock data for registration search (only used if USE_MOCK_DATA is true)
     */
    function getMockRegistrationData($registration, $state) {
        return ['success' => true, 'data' => ['message' => 'Mock data not used - using real API calls']];
    }

    $searchResults = null;
    $errorMessage = '';
    $searchType = '';
    $searchValue = '';
    $state = '';
    $apiKeyTest = null;

    if (!isset($_GET['skip_api_test'])) {
        try {
            $apiKeyTest = callBlueFlagApi('GET', '/auth/test');
        } catch (Exception $e) {
            $apiKeyTest = [
                'success' => false,
                'error' => 'API test error: ' . $e->getMessage()
            ];
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $searchValue = isset($_POST['search_value']) ? trim($_POST['search_value']) : '';
        $state = isset($_POST['state']) ? trim($_POST['state']) : '';
        
        if (empty($searchValue)) {
            $errorMessage = 'Please enter a VIN or registration plate.';
        } else {
            if (strlen($searchValue) == 17) {
                $searchType = 'vin';
                $searchResults = searchPpsrByVin($searchValue);
            } else {
                $searchType = 'registration';
                if (empty($state)) {
                    $errorMessage = 'Please select a state for the registration plate.';
                } else {
                    $searchResults = searchPpsrByRegistration($searchValue, $state);
                }
            }
        }
    }

    $phpErrors = ob_get_clean();
} catch (Exception $e) {
    $phpErrors = "Exception caught: " . $e->getMessage();
    ob_end_clean();
}

ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlueFlag API Test - AWS Auth Implementation</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; color: #333; }
        .container { max-width: 1000px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 12px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; border-radius: 4px; font-weight: bold; }
        button:hover { background: #45a049; }
        .error { color: #d32f2f; margin-bottom: 15px; padding: 10px; background-color: #ffebee; border-radius: 4px; }
        .results { margin-top: 30px; border-top: 1px solid #ddd; padding-top: 20px; }
        .vehicle-info { background: #f9f9f9; padding: 20px; margin-bottom: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .alert { padding: 15px; margin-bottom: 15px; border-radius: 4px; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-warning { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-info { background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; font-weight: bold; }
        tr:hover { background-color: #f5f5f5; }
        .section { margin-bottom: 30px; }
        .section h3 { border-bottom: 2px solid #eee; padding-bottom: 10px; color: #2c3e50; }
        .section h4 { margin-top: 20px; color: #3498db; }
        .back-button { display: inline-block; margin-top: 20px; padding: 10px 15px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; }
        .back-button:hover { background: #2980b9; }
        .footer { margin-top: 50px; padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #777; }
        .debug { background: #f8f9fa; border: 1px solid #ddd; padding: 15px; margin-top: 30px; font-family: monospace; white-space: pre-wrap; }
        .api-key-info { background: #f0f8ff; border: 1px solid #b8daff; padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .collapsible { background-color: #f1f1f1; color: #444; cursor: pointer; padding: 18px; width: 100%; border: none; text-align: left; outline: none; font-size: 15px; margin-bottom: 5px; border-radius: 4px; }
        .active, .collapsible:hover { background-color: #e0e0e0; }
        .content { padding: 0 18px; max-height: 0; overflow: hidden; transition: max-height 0.2s ease-out; background-color: #f9f9f9; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>BlueFlag API - Complete Vehicle Check (AWS Auth)</h1>
        <p>This test page implements all BlueFlag API endpoints with AWS Signature Version 4 authentication.</p>
        
        <?php if (!empty($phpErrors)): ?>
            <div class="error">
                <h3>PHP Errors:</h3>
                <pre><?php echo htmlspecialchars($phpErrors); ?></pre>
            </div>
        <?php endif; ?>
        
        <?php if ($apiKeyTest !== null): ?>
            <div class="api-key-info">
                <h3>API Key Test Results</h3>
                <p><strong>Status Code:</strong> <?php echo $apiKeyTest['status_code'] ?? 'N/A'; ?></p>
                
                <?php if (isset($apiKeyTest['success']) && $apiKeyTest['success']): ?>
                    <div class="alert alert-success">API key is valid and working correctly.</div>
                <?php elseif (isset($apiKeyTest['status_code']) && ($apiKeyTest['status_code'] == 401 || $apiKeyTest['status_code'] == 403)): ?>
                    <div class="alert alert-danger">
                        <strong>API Authentication Error:</strong> The API key appears to be invalid or doesn't have the necessary permissions.
                        <p>Please check that your API key is correct and has access to the required endpoints.</p>
                        <p>You can <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?skip_api_test=1">skip this test</a> and proceed with the search.</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <strong>API Connection Issue:</strong> Received unexpected status code when testing API key.
                        <p>This could indicate a network issue or a problem with the BlueFlag API service.</p>
                        <p>You can <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?skip_api_test=1">skip this test</a> and proceed with the search.</p>
                    </div>
                <?php endif; ?>
                
                <button type="button" class="collapsible">Show API Key Test Details</button>
                <div class="content">
                    <pre><?php print_r($apiKeyTest); ?></pre>
                </div>
                
                <p><strong>API Key Format:</strong> 
                <?php 
                    $keyPattern = '/^secret_(SANDBOX|PRODUCTION)_[A-Za-z0-9_-]{40,}$/';
                    if (preg_match($keyPattern, BLUEFLAG_API_SANDBOX_KEY)) {
                        echo '<span style="color: green;">Valid format</span>';
                    } else {
                        echo '<span style="color: red;">Invalid format</span> (Should start with "secret_SANDBOX_" or "secret_PRODUCTION_" followed by at least 40 alphanumeric characters)';
                    }
                ?>
                </p>
                
                <p><strong>API Environment:</strong> 
                <?php 
                    if (strpos(BLUEFLAG_API_SANDBOX_KEY, 'SANDBOX') !== false) {
                        echo 'Sandbox';
                    } elseif (strpos(BLUEFLAG_API_SANDBOX_KEY, 'PRODUCTION') !== false) {
                        echo 'Production';
                    } else {
                        echo 'Unknown';
                    }
                ?>
                </p>
                
                <p><strong>API URL:</strong> <?php echo BLUEFLAG_API_SANDBOX_URL; ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errorMessage)): ?>
            <div class="error"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        
        <?php if ($searchResults === null): ?>
            <!-- Search Form -->
            <form method="post" action="">
                <div class="form-group">
                    <label for="search_value">Enter VIN or Registration Plate:</label>
                    <input type="text" id="search_value" name="search_value" required placeholder="Enter 17-character VIN or registration plate">
                </div>
                
                <div class="form-group" id="state_group" style="display: none;">
                    <label for="state">Select State:</label>
                    <select id="state" name="state">
                        <option value="">Select State</option>
                        <option value="ACT">Australian Capital Territory</option>
                        <option value="NSW">New South Wales</option>
                        <option value="NT">Northern Territory</option>
                        <option value="QLD">Queensland</option>
                        <option value="SA">South Australia</option>
                        <option value="TAS">Tasmania</option>
                        <option value="VIC">Victoria</option>
                        <option value="WA">Western Australia</option>
                    </select>
                </div>
                
                <button type="submit">Search</button>
            </form>
            
            <script>
                document.getElementById('search_value').addEventListener('input', function() {
                    var value = this.value.trim();
                    var stateGroup = document.getElementById('state_group');
                    
                    if (value.length == 17) {
                        stateGroup.style.display = 'none';
                    } else if (value.length > 0) {
                        stateGroup.style.display = 'block';
                    } else {
                        stateGroup.style.display = 'none';
                    }
                });
                
                var coll = document.getElementsByClassName("collapsible");
                for (var i = 0; i < coll.length; i++) {
                    coll[i].addEventListener("click", function() {
                        this.classList.toggle("active");
                        var content = this.nextElementSibling;
                        if (content.style.maxHeight) {
                            content.style.maxHeight = null;
                        } else {
                            content.style.maxHeight = content.scrollHeight + "px";
                        }
                    });
                }
            </script>
        <?php else: ?>
            <!-- Search Results -->
            <div class="results">
                <h2>Vehicle Report</h2>
                
                <?php if (!$searchResults['success']): ?>
                    <div class="alert alert-danger">
                        <strong>Error:</strong> We encountered issues while retrieving vehicle information.
                        <?php if (!empty($searchResults['errors'])): ?>
                            <ul>
                                <?php foreach ($searchResults['errors'] as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    
                    <h3>API Response Details</h3>
                    <p>The following information may help diagnose the issue:</p>
                    
                    <?php foreach ($searchResults['raw_responses'] as $endpoint => $response): ?>
                        <button type="button" class="collapsible"><?php echo ucwords(str_replace('_', ' ', $endpoint)); ?> Response</button>
                        <div class="content">
                            <h4>Status Code: <?php echo $response['status_code'] ?? 'N/A'; ?></h4>
                            <?php if (isset($response['raw_response'])): ?>
                                <h4>Raw Response:</h4>
                                <pre><?php echo htmlspecialchars($response['raw_response']); ?></pre>
                            <?php endif; ?>
                            
                            <?php if (isset($response['verbose'])): ?>
                                <h4>cURL Verbose Log:</h4>
                                <pre><?php echo htmlspecialchars($response['verbose']); ?></pre>
                            <?php endif; ?>
                            
                            <?php if (isset($response['info'])): ?>
                                <h4>cURL Info:</h4>
                                <pre><?php print_r($response['info']); ?></pre>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    
                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="back-button">Back to Search</a>
                <?php else: ?>
                    <?php $data = $searchResults['data']; ?>
                    
                    <div class="vehicle-info">
                        <h3>Vehicle Summary</h3>
                        <p><strong>Make:</strong> <?php echo htmlspecialchars($data['vehicle']['make'] ?? 'N/A'); ?></p>
                        <p><strong>Model:</strong> <?php echo htmlspecialchars($data['vehicle']['model'] ?? 'N/A'); ?></p>
                        <p><strong>Year:</strong> <?php echo htmlspecialchars($data['vehicle']['year'] ?? 'N/A'); ?></p>
                        <p><strong>Body Type:</strong> <?php echo htmlspecialchars($data['vehicle']['body_type'] ?? 'N/A'); ?></p>
                        <p><strong>Color:</strong> <?php echo htmlspecialchars($data['vehicle']['color'] ?? 'N/A'); ?></p>
                        
                        <?php if (isset($data['vehicle']['vin'])): ?>
                            <p><strong>VIN:</strong> <?php echo htmlspecialchars($data['vehicle']['vin']); ?></p>
                        <?php endif; ?>
                        
                        <?php if (isset($data['vehicle']['registration'])): ?>
                            <p><strong>Registration:</strong> <?php echo htmlspecialchars($data['vehicle']['registration']); ?></p>
                            <p><strong>State:</strong> <?php echo htmlspecialchars($data['vehicle']['state']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="section">
                        <h3>NEVDIS Vehicle Details</h3>
                        <pre><?php print_r($data['nevdis']); ?></pre>
                    </div>
                    
                    <div class="section">
                        <h3>Written-Off Vehicle Check</h3>
                        <pre><?php print_r($data['written_off']); ?></pre>
                    </div>
                    
                    <div class="section">
                        <h3>Stolen Vehicle Check</h3>
                        <pre><?php print_r($data['stolen']); ?></pre>
                    </div>
                    
                    <div class="section">
                        <h3>Build & Compliance</h3>
                        <pre><?php print_r($data['build_compliance']); ?></pre>
                    </div>
                    
                    <div class="section">
                        <h3>NEVDIS Lookup</h3>
                        <pre><?php print_r($data['nevdis_lookup']); ?></pre>
                    </div>
                    
                    <div class="section">
                        <h3>PPSR Information</h3>
                        <pre><?php print_r($data['ppsr']); ?></pre>
                    </div>
                    
                    <?php if (isset($data['ppsr_download'])): ?>
                        <div class="section">
                            <h3>PPSR Download</h3>
                            <pre><?php print_r($data['ppsr_download']); ?></pre>
                            
                            <?php if (isset($data['ppsr_download']['certificate_url'])): ?>
                                <div class="pdf-container">
                                    <h4>PPSR Certificate</h4>
                                    <iframe src="<?php echo htmlspecialchars($data['ppsr_download']['certificate_url']); ?>" width="100%" height="500px"></iframe>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="back-button">New Search</a>
                <?php endif; ?>
            </div>
            
            <script>
                var coll = document.getElementsByClassName("collapsible");
                for (var i = 0; i < coll.length; i++) {
                    coll[i].addEventListener("click", function() {
                        this.classList.toggle("active");
                        var content = this.nextElementSibling;
                        if (content.style.maxHeight) {
                            content.style.maxHeight = null;
                        } else {
                            content.style.maxHeight = content.scrollHeight + "px";
                        }
                    });
                }
            </script>
        <?php endif; ?>
        
        <div class="footer">
            <p>PHP Version: <?php echo phpversion(); ?></p>
            <p>Server Software: <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
            <p>Using Mock Data: <?php echo USE_MOCK_DATA ? 'Yes' : 'No'; ?></p>
        </div>
        
        <div class="debug">
            <h3>Debug Information</h3>
            <p>Current Time: <?php echo date('Y-m-d H:i:s'); ?></p>
            <p>Script Path: <?php echo $_SERVER['SCRIPT_FILENAME']; ?></p>
            <p>PHP Extensions: <?php echo implode(', ', get_loaded_extensions()); ?></p>
            <p>cURL Enabled: <?php echo function_exists('curl_version') ? 'Yes' : 'No'; ?></p>
            <?php if (function_exists('curl_version')): ?>
                <?php $curlInfo = curl_version(); ?>
                <p>cURL Version: <?php echo $curlInfo['version']; ?></p>
                <p>SSL Version: <?php echo $curlInfo['ssl_version']; ?></p>
            <?php endif; ?>
            
            <h4>API Key Information</h4>
            <p>API Key (first 10 chars): <?php echo substr(BLUEFLAG_API_SANDBOX_KEY, 0, 10); ?>...</p>
            <p>API Key Length: <?php echo strlen(BLUEFLAG_API_SANDBOX_KEY); ?> characters</p>
            
            <h4>Server Information</h4>
            <p>Server IP: <?php echo $_SERVER['SERVER_ADDR'] ?? 'N/A'; ?></p>
            <p>Remote IP: <?php echo $_SERVER['REMOTE_ADDR'] ?? 'N/A'; ?></p>
            <p>HTTP Host: <?php echo $_SERVER['HTTP_HOST'] ?? 'N/A'; ?></p>
            
            <h4>Authentication Headers</h4>
            <p>The following shows a sample of the authentication headers being generated:</p>
            <?php
            try {
                $sampleHeaders = generateAwsAuthHeaders('POST', '/nevdis/vehicle_details', ['vin' => 'SAMPLE_VIN_NUMBER']);
                echo '<pre>' . htmlspecialchars(print_r($sampleHeaders, true)) . '</pre>';
            } catch (Exception $e) {
                echo '<p>Error generating sample headers: ' . htmlspecialchars($e->getMessage()) . '</p>';
            }
            ?>
        </div>
    </div>
</body>
</html>
<?php
echo ob_get_clean();
?>
