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
        
        $vehicleDetails = callBlueFlagApi('/api/v1/nevdis/vehicle_details', [
            'vin' => $vin
        ]);
        
        if (!$vehicleDetails['success']) {
            $errors[] = 'Vehicle details: ' . $vehicleDetails['error'];
        } else {
            $results['vehicle'] = $vehicleDetails['data']['vehicle'] ?? [];
            $results['nevdis'] = $vehicleDetails['data'] ?? [];
        }
        
        $writtenOffCheck = callBlueFlagApi('/api/v1/nevdis/written_off_vehicle', [
            'vin' => $vin
        ]);
        
        if (!$writtenOffCheck['success']) {
            $errors[] = 'Written-off check: ' . $writtenOffCheck['error'];
        } else {
            $results['written_off'] = $writtenOffCheck['data'] ?? [];
        }
        
        $stolenCheck = callBlueFlagApi('/api/v1/nevdis/stolen_check', [
            'vin' => $vin
        ]);
        
        if (!$stolenCheck['success']) {
            $errors[] = 'Stolen check: ' . $stolenCheck['error'];
        } else {
            $results['stolen'] = $stolenCheck['data'] ?? [];
        }
        
        $buildCompliance = callBlueFlagApi('/api/v1/nevdis/build_and_compliance', [
            'vin' => $vin
        ]);
        
        if (!$buildCompliance['success']) {
            $errors[] = 'Build compliance: ' . $buildCompliance['error'];
        } else {
            $results['build_compliance'] = $buildCompliance['data'] ?? [];
        }
        
        $nevdisLookup = callBlueFlagApi('/api/v1/nevdis/lookup', [
            'vin' => $vin
        ]);
        
        if (!$nevdisLookup['success']) {
            $errors[] = 'NEVDIS lookup: ' . $nevdisLookup['error'];
        } else {
            $results['nevdis_lookup'] = $nevdisLookup['data'] ?? [];
        }
        
        $ppsrResults = callBlueFlagApi('/api/v1/ppsr/search/vin', [
            'vin' => $vin
        ]);
        
        if (!$ppsrResults['success']) {
            $errors[] = 'PPSR search: ' . $ppsrResults['error'];
        } else {
            $results['ppsr'] = $ppsrResults['data'] ?? [];
            
            if (isset($ppsrResults['data']['search_number'])) {
                $ppsrDownload = callBlueFlagApi('/api/v1/ppsr/download', [
                    'search_number' => $ppsrResults['data']['search_number']
                ]);
                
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
            'errors' => $errors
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
        
        $vehicleDetails = callBlueFlagApi('/api/v1/nevdis/vehicle_details', [
            'registration' => $registration,
            'state' => $state
        ]);
        
        if (!$vehicleDetails['success']) {
            $errors[] = 'Vehicle details: ' . $vehicleDetails['error'];
        } else {
            $results['vehicle'] = $vehicleDetails['data']['vehicle'] ?? [];
            $results['nevdis'] = $vehicleDetails['data'] ?? [];
            
            $vin = $vehicleDetails['data']['vehicle']['vin'] ?? null;
            
            if ($vin) {
                $writtenOffCheck = callBlueFlagApi('/api/v1/nevdis/written_off_vehicle', [
                    'vin' => $vin
                ]);
                
                if (!$writtenOffCheck['success']) {
                    $errors[] = 'Written-off check: ' . $writtenOffCheck['error'];
                } else {
                    $results['written_off'] = $writtenOffCheck['data'] ?? [];
                }
                
                $stolenCheck = callBlueFlagApi('/api/v1/nevdis/stolen_check', [
                    'vin' => $vin
                ]);
                
                if (!$stolenCheck['success']) {
                    $errors[] = 'Stolen check: ' . $stolenCheck['error'];
                } else {
                    $results['stolen'] = $stolenCheck['data'] ?? [];
                }
                
                $buildCompliance = callBlueFlagApi('/api/v1/nevdis/build_and_compliance', [
                    'vin' => $vin
                ]);
                
                if (!$buildCompliance['success']) {
                    $errors[] = 'Build compliance: ' . $buildCompliance['error'];
                } else {
                    $results['build_compliance'] = $buildCompliance['data'] ?? [];
                }
                
                $nevdisLookup = callBlueFlagApi('/api/v1/nevdis/lookup', [
                    'vin' => $vin
                ]);
                
                if (!$nevdisLookup['success']) {
                    $errors[] = 'NEVDIS lookup: ' . $nevdisLookup['error'];
                } else {
                    $results['nevdis_lookup'] = $nevdisLookup['data'] ?? [];
                }
                
                $ppsrResults = callBlueFlagApi('/api/v1/ppsr/search/vin', [
                    'vin' => $vin
                ]);
                
                if (!$ppsrResults['success']) {
                    $errors[] = 'PPSR search: ' . $ppsrResults['error'];
                } else {
                    $results['ppsr'] = $ppsrResults['data'] ?? [];
                    
                    if (isset($ppsrResults['data']['search_number'])) {
                        $ppsrDownload = callBlueFlagApi('/api/v1/ppsr/download', [
                            'search_number' => $ppsrResults['data']['search_number']
                        ]);
                        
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
            'errors' => $errors
        ];
    }

    /**
     * Call the BlueFlag API
     * 
     * @param string $endpoint API endpoint
     * @param array $data Request data
     * @return array API response
     */
    function callBlueFlagApi($endpoint, $data) {
        $apiUrl = BLUEFLAG_API_SANDBOX_URL . $endpoint;
        
        $ch = curl_init($apiUrl);
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . BLUEFLAG_API_SANDBOX_KEY
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        curl_close($ch);
        
        if ($error) {
            return [
                'success' => false,
                'error' => 'cURL Error: ' . $error
            ];
        }
        
        $result = json_decode($response, true);
        
        if ($statusCode != 200) {
            return [
                'success' => false,
                'error' => isset($result['error']) ? $result['error'] : 'Unknown API error (Status: ' . $statusCode . ')'
            ];
        }
        
        return [
            'success' => true,
            'data' => $result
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
    <title>BlueFlag API Test - Complete Implementation</title>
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
    </style>
</head>
<body>
    <div class="container">
        <h1>BlueFlag API - Complete Vehicle Check</h1>
        <p>This test page implements all BlueFlag API endpoints for comprehensive vehicle checks.</p>
        
        <?php if (!empty($phpErrors)): ?>
            <div class="error">
                <h3>PHP Errors:</h3>
                <pre><?php echo htmlspecialchars($phpErrors); ?></pre>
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
        </div>
    </div>
</body>
</html>
<?php
echo ob_get_clean();
?>
