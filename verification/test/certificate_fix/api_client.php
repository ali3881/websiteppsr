<?php
/**
 * InfoAgent API Client for PPSR API Integration
 * 
 * This file handles the InfoAgent API integration with the PPSR database
 * for VIN searches, registration number searches, and other PPSR-related operations.
 * It uses OAuth authentication with client credentials.
 */

/**
 * Get an OAuth access token from the InfoAgent API
 * 
 * @return string|null The access token or null if authentication failed
 */
function getInfoAgentAccessToken() {
    $tokenCacheFile = INFOAGENT_TOKEN_CACHE_FILE;
    
    if (file_exists($tokenCacheFile)) {
        $tokenData = json_decode(file_get_contents($tokenCacheFile), true);
        
        if (isset($tokenData['expires_at']) && $tokenData['expires_at'] > (time() + 300)) {
            return $tokenData['access_token'];
        }
    }
    
    try {
        $ch = curl_init(INFOAGENT_API_URL . INFOAGENT_OAUTH_ENDPOINT);
        
        $postData = [
            'grant_type' => 'client_credentials',
            'client_id' => INFOAGENT_CLIENT_ID,
            'client_secret' => INFOAGENT_CLIENT_SECRET
        ];
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($curlError) {
            error_log("InfoAgent API authentication cURL error: " . $curlError);
            return null;
        }
        
        if ($httpCode == 200) {
            $tokenData = json_decode($response, true);
            
            if (isset($tokenData['access_token']) && isset($tokenData['expires_in'])) {
                $tokenData['expires_at'] = time() + $tokenData['expires_in'];
                
                $cacheDir = dirname($tokenCacheFile);
                if (!file_exists($cacheDir)) {
                    mkdir($cacheDir, 0755, true);
                }
                
                file_put_contents($tokenCacheFile, json_encode($tokenData));
                
                return $tokenData['access_token'];
            }
        }
        
        error_log("InfoAgent API authentication failed: HTTP $httpCode - $response");
        return null;
    } catch (Exception $e) {
        error_log("InfoAgent API authentication error: " . $e->getMessage());
        return null;
    }
}

/**
 * Performs a VIN search using the InfoAgent API
 * 
 * @param string $vin The Vehicle Identification Number to search for
 * @param int $userId The ID of the user performing the search
 * @param string $state Optional state parameter
 * @return array The search result data
 */
function performVinSearch($vin, $userId = null, $state = null) {
    global $conn;
    
    $requestData = json_encode(['vin' => $vin, 'state' => $state]);
    
    if ($conn && $userId) {
        $stmt = $conn->prepare("INSERT INTO api_logs (user_id, request_type, request_data, status) VALUES (?, 'VIN_SEARCH_INFOAGENT', ?, 'PENDING')");
        $stmt->bind_param("is", $userId, $requestData);
        $stmt->execute();
        $logId = $stmt->insert_id;
    } else {
        $logId = null;
    }
    
    try {
        $accessToken = getInfoAgentAccessToken();
        
        if (!$accessToken) {
            throw new Exception("Failed to obtain access token from InfoAgent API");
        }
        
        $requestBody = [
            'vin' => $vin
        ];
        
        if ($state) {
            $requestBody['state'] = $state;
        }
        
        $requestBody['clientReference'] = 'PPSR_' . time() . '_' . ($userId ? $userId : 'guest');
        
        $logsDir = __DIR__ . '/../logs';
        if (!file_exists($logsDir)) {
            mkdir($logsDir, 0755, true);
        }
        
        $requestLogFile = $logsDir . '/infoagent_request_' . time() . '.json';
        file_put_contents($requestLogFile, json_encode($requestBody, JSON_PRETTY_PRINT));
        
        $ch = curl_init(INFOAGENT_API_URL . INFOAGENT_PPSR_REPORT_ENDPOINT);
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestBody));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken
        ]);
        
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($curlError) {
            throw new Exception("cURL Error: " . $curlError);
        }
        
        if ($httpCode != 200) {
            throw new Exception("HTTP Error: " . $httpCode . " - " . $response);
        }
        
        $responseLogFile = $logsDir . '/infoagent_response_' . time() . '.json';
        file_put_contents($responseLogFile, $response);
        
        $responseData = json_decode($response, true);
        
        if ($conn && $logId) {
            $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'SUCCESS' WHERE id = ?");
            $stmt->bind_param("si", $response, $logId);
            $stmt->execute();
        }
        
        return [
            'success' => true,
            'data' => $responseData,
            'raw_response' => $response
        ];
    } catch (Exception $e) {
        $errorMessage = "Error: " . $e->getMessage();
        $errorData = json_encode([
            'message' => $e->getMessage(),
            'code' => $e->getCode(),
            'trace' => $e->getTraceAsString()
        ]);
        
        if ($conn && $logId) {
            $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'ERROR' WHERE id = ?");
            $stmt->bind_param("si", $errorData, $logId);
            $stmt->execute();
        }
        
        error_log("InfoAgent API Error: " . $errorMessage);
        
        return [
            'success' => false,
            'error' => $errorMessage,
            'error_data' => $errorData
        ];
    }
}

/**
 * Retrieves a PPSR certificate from the InfoAgent API
 * 
 * @param string $transactionId The transaction ID of the search
 * @param int $userId The ID of the user requesting the certificate
 * @return array The result data
 */
function getPpsrCertificate($transactionId, $userId = null) {
    global $conn;
    
    if (empty($transactionId)) {
        error_log("Certificate request failed: Transaction ID is empty");
        return [
            'success' => false,
            'error' => 'Transaction ID is required'
        ];
    }
    
    $requestData = json_encode([
        'transactionId' => $transactionId
    ]);
    
    if ($conn && $userId) {
        $stmt = $conn->prepare("INSERT INTO api_logs (user_id, request_type, request_data, status) VALUES (?, 'CERTIFICATE_INFOAGENT', ?, 'PENDING')");
        $stmt->bind_param("is", $userId, $requestData);
        $stmt->execute();
        $logId = $stmt->insert_id;
    } else {
        $logId = null;
    }
    
    $certificatesDir = __DIR__ . '/../certificates';
    if (!file_exists($certificatesDir)) {
        if (!mkdir($certificatesDir, 0755, true)) {
            error_log("Failed to create certificates directory: $certificatesDir");
            return [
                'success' => false,
                'error' => 'Failed to create certificates directory'
            ];
        }
    }
    
    $filename = 'ppsr_certificate_' . $transactionId . '.pdf';
    $filepath = $certificatesDir . '/' . $filename;
    
    if (file_exists($filepath) && (time() - filemtime($filepath) < 86400)) {
        error_log("Using cached certificate for transaction ID: $transactionId at $filepath");
        if ($conn && $logId) {
            $responseData = json_encode(['filename' => $filename, 'filepath' => $filepath, 'cached' => true]);
            $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'SUCCESS' WHERE id = ?");
            $stmt->bind_param("si", $responseData, $logId);
            $stmt->execute();
        }
        
        return [
            'success' => true,
            'filepath' => $filepath
        ];
    }
    
    try {
        $accessToken = getInfoAgentAccessToken();
        
        if (!$accessToken) {
            throw new Exception("Failed to obtain access token from InfoAgent API");
        }
        
        $endpoint = str_replace('{transactionId}', $transactionId, INFOAGENT_PPSR_CERTIFICATE_ENDPOINT);
        
        $logsDir = __DIR__ . '/../logs';
        if (!file_exists($logsDir)) {
            mkdir($logsDir, 0755, true);
        }
        
        $requestLogFile = $logsDir . '/infoagent_certificate_request_' . time() . '.json';
        file_put_contents($requestLogFile, $requestData);
        
        error_log("Requesting certificate for transaction ID: $transactionId from " . INFOAGENT_API_URL . $endpoint);
        
        $ch = curl_init(INFOAGENT_API_URL . $endpoint);
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/pdf',
            'Authorization: Bearer ' . $accessToken
        ]);
        
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);
        
        if ($curlError) {
            throw new Exception("cURL Error: " . $curlError);
        }
        
        if ($httpCode != 200) {
            $responseLogFile = $logsDir . '/infoagent_certificate_error_' . time() . '.txt';
            file_put_contents($responseLogFile, $response);
            throw new Exception("HTTP Error: " . $httpCode . " - Response logged to $responseLogFile");
        }
        
        if (strpos($contentType, 'application/pdf') === false && strpos($contentType, 'application/octet-stream') === false) {
            $responseLogFile = $logsDir . '/infoagent_certificate_response_' . time() . '.json';
            file_put_contents($responseLogFile, $response);
            
            $jsonResponse = json_decode($response, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($jsonResponse['message'])) {
                throw new Exception("API Error: " . $jsonResponse['message']);
            } else {
                throw new Exception("Invalid response content type: " . $contentType);
            }
        }
        
        if (file_put_contents($filepath, $response) === false) {
            throw new Exception("Failed to save certificate file to $filepath");
        }
        
        error_log("Certificate saved successfully to: $filepath");
        
        if ($conn && $logId) {
            $responseData = json_encode(['filename' => $filename, 'filepath' => $filepath]);
            $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'SUCCESS' WHERE id = ?");
            $stmt->bind_param("si", $responseData, $logId);
            $stmt->execute();
        }
        
        return [
            'success' => true,
            'filepath' => $filepath
        ];
    } catch (Exception $e) {
        $errorMessage = "Error: " . $e->getMessage();
        $errorData = json_encode([
            'message' => $e->getMessage(),
            'code' => $e->getCode(),
            'trace' => $e->getTraceAsString()
        ]);
        
        if ($conn && $logId) {
            $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'ERROR' WHERE id = ?");
            $stmt->bind_param("si", $errorData, $logId);
            $stmt->execute();
        }
        
        error_log("InfoAgent Certificate API Error: " . $errorMessage);
        
        return [
            'success' => false,
            'error' => $errorMessage,
            'error_data' => $errorData
        ];
    }
}

/**
 * Wrapper function for backward compatibility
 * 
 * @param string $vin The Vehicle Identification Number to search for
 * @param string $state Optional state parameter
 * @return array The search result data
 */
function searchPpsrByVin($vin, $state = null) {
    global $conn;
    
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    return performVinSearch($vin, $userId, $state);
}

/**
 * Performs a PPSR search by registration plate
 * 
 * @param string $registrationNumber The registration plate number
 * @param string $state The state of registration (e.g., NSW, VIC, QLD)
 * @param int $userId The ID of the user making the search
 * @return array The search result data
 */
function performRegistrationSearch($registrationNumber, $state, $userId = null) {
    global $conn;
    
    $requestData = json_encode([
        'registrationNumber' => $registrationNumber,
        'state' => $state
    ]);
    
    if ($conn && $userId) {
        $stmt = $conn->prepare("INSERT INTO api_logs (user_id, request_type, request_data, status) VALUES (?, 'REG_SEARCH_INFOAGENT', ?, 'PENDING')");
        $stmt->bind_param("is", $userId, $requestData);
        $stmt->execute();
        $logId = $stmt->insert_id;
    } else {
        $logId = null;
    }
    
    try {
        $accessToken = getInfoAgentAccessToken();
        
        if (!$accessToken) {
            throw new Exception("Failed to obtain access token from InfoAgent API");
        }
        
        $requestBody = [
            'registrationNumber' => $registrationNumber,
            'state' => $state
        ];
        
        $requestBody['clientReference'] = 'PPSR_REG_' . time() . '_' . ($userId ? $userId : 'guest');
        
        $logsDir = __DIR__ . '/../logs';
        if (!file_exists($logsDir)) {
            mkdir($logsDir, 0755, true);
        }
        
        $requestLogFile = $logsDir . '/infoagent_request_reg_' . time() . '.json';
        file_put_contents($requestLogFile, json_encode($requestBody, JSON_PRETTY_PRINT));
        
        $ch = curl_init(INFOAGENT_API_URL . INFOAGENT_PPSR_REPORT_ENDPOINT);
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestBody));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken
        ]);
        
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($curlError) {
            throw new Exception("cURL Error: " . $curlError);
        }
        
        if ($httpCode != 200) {
            throw new Exception("HTTP Error: " . $httpCode . " - " . $response);
        }
        
        $responseLogFile = $logsDir . '/infoagent_response_reg_' . time() . '.json';
        file_put_contents($responseLogFile, $response);
        
        $responseData = json_decode($response, true);
        
        if ($conn && $logId) {
            $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'SUCCESS' WHERE id = ?");
            $stmt->bind_param("si", $response, $logId);
            $stmt->execute();
        }
        
        return [
            'success' => true,
            'data' => $responseData,
            'raw_response' => $response
        ];
    } catch (Exception $e) {
        $errorMessage = "Error: " . $e->getMessage();
        $errorData = json_encode([
            'message' => $e->getMessage(),
            'code' => $e->getCode(),
            'trace' => $e->getTraceAsString()
        ]);
        
        if ($conn && $logId) {
            $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'ERROR' WHERE id = ?");
            $stmt->bind_param("si", $errorData, $logId);
            $stmt->execute();
        }
        
        error_log("InfoAgent API Error: " . $errorMessage);
        
        return [
            'success' => false,
            'error' => $errorMessage,
            'error_data' => $errorData
        ];
    }
}

/**
 * Generates a PDF report from search results
 * 
 * @param array $searchData The search result data
 * @param string $vin The Vehicle Identification Number
 * @param int $searchId The ID of the search record
 * @return string The path to the generated PDF file
 */
function generatePdfReport($searchData, $vin, $searchId) {
    
    $reportDir = __DIR__ . '/../reports';
    if (!file_exists($reportDir)) {
        mkdir($reportDir, 0755, true);
    }
    
    $filename = 'report_' . $searchId . '_' . time() . '.pdf';
    $filepath = $reportDir . '/' . $filename;
    
    $content = '<html><head><title>PPSR Report: ' . $vin . '</title></head><body>';
    $content .= '<h1>PPSR Vehicle Search Report</h1>';
    $content .= '<p>VIN: ' . htmlspecialchars($vin) . '</p>';
    $content .= '<p>Search Date: ' . date('Y-m-d H:i:s') . '</p>';
    
    $content .= '<h2>Search Results</h2>';
    
    if (isset($searchData['data']) && is_array($searchData['data'])) {
        $data = $searchData['data'];
        
        if (isset($data['transactionId'])) {
            $content .= '<p><strong>Transaction ID:</strong> ' . htmlspecialchars($data['transactionId']) . '</p>';
        }
        
        if (isset($data['vehicle'])) {
            $vehicle = $data['vehicle'];
            $content .= '<h3>Vehicle Details</h3>';
            $content .= '<table border="1" cellpadding="5" cellspacing="0">';
            
            foreach ($vehicle as $key => $value) {
                if (is_string($value) || is_numeric($value)) {
                    $content .= '<tr><td>' . htmlspecialchars(ucfirst($key)) . '</td><td>' . htmlspecialchars($value) . '</td></tr>';
                }
            }
            
            $content .= '</table>';
        }
        
        if (isset($data['ppsr'])) {
            $ppsr = $data['ppsr'];
            $content .= '<h3>PPSR Information</h3>';
            
            if (isset($ppsr['securityInterests'])) {
                $content .= '<h4>Security Interests</h4>';
                
                if (count($ppsr['securityInterests']) > 0) {
                    $content .= '<table border="1" cellpadding="5" cellspacing="0">';
                    $content .= '<tr><th>Registration Number</th><th>Type</th><th>Status</th><th>Date</th></tr>';
                    
                    foreach ($ppsr['securityInterests'] as $interest) {
                        $content .= '<tr>';
                        $content .= '<td>' . (isset($interest['registrationNumber']) ? htmlspecialchars($interest['registrationNumber']) : 'N/A') . '</td>';
                        $content .= '<td>' . (isset($interest['type']) ? htmlspecialchars($interest['type']) : 'N/A') . '</td>';
                        $content .= '<td>' . (isset($interest['status']) ? htmlspecialchars($interest['status']) : 'N/A') . '</td>';
                        $content .= '<td>' . (isset($interest['date']) ? htmlspecialchars($interest['date']) : 'N/A') . '</td>';
                        $content .= '</tr>';
                    }
                    
                    $content .= '</table>';
                } else {
                    $content .= '<p>No security interests found.</p>';
                }
            }
            
            if (isset($ppsr['writtenOff'])) {
                $content .= '<h4>Written Off Status</h4>';
                
                if ($ppsr['writtenOff'] === true) {
                    $content .= '<p style="color: red; font-weight: bold;">This vehicle has been reported as written off.</p>';
                    
                    if (isset($ppsr['writtenOffDetails'])) {
                        $content .= '<table border="1" cellpadding="5" cellspacing="0">';
                        foreach ($ppsr['writtenOffDetails'] as $key => $value) {
                            $content .= '<tr><td>' . htmlspecialchars(ucfirst($key)) . '</td><td>' . htmlspecialchars($value) . '</td></tr>';
                        }
                        $content .= '</table>';
                    }
                } else {
                    $content .= '<p style="color: green; font-weight: bold;">This vehicle has not been reported as written off.</p>';
                }
            }
            
            if (isset($ppsr['stolen'])) {
                $content .= '<h4>Stolen Status</h4>';
                
                if ($ppsr['stolen'] === true) {
                    $content .= '<p style="color: red; font-weight: bold;">This vehicle has been reported as stolen.</p>';
                    
                    if (isset($ppsr['stolenDetails'])) {
                        $content .= '<table border="1" cellpadding="5" cellspacing="0">';
                        foreach ($ppsr['stolenDetails'] as $key => $value) {
                            $content .= '<tr><td>' . htmlspecialchars(ucfirst($key)) . '</td><td>' . htmlspecialchars($value) . '</td></tr>';
                        }
                        $content .= '</table>';
                    }
                } else {
                    $content .= '<p style="color: green; font-weight: bold;">This vehicle has not been reported as stolen.</p>';
                }
            }
        }
    } else {
        $content .= '<p style="color: red; font-weight: bold;">No data available or invalid response format.</p>';
        $content .= '<pre>' . print_r($searchData, true) . '</pre>';
    }
    
    $content .= '</body></html>';
    
    file_put_contents($filepath, $content);
    
    return $filepath;
}

/**
 * Generates an HTML report from search results
 * 
 * @param array $searchData The search result data
 * @param string $vin The Vehicle Identification Number
 * @param int $searchId The ID of the search record
 * @return string The HTML content of the report
 */
function generateHtmlReport($searchData, $vin, $searchId) {
    
    $content = '<div class="report-container">';
    $content .= '<h1>PPSR Vehicle Search Report</h1>';
    $content .= '<p><strong>VIN:</strong> ' . htmlspecialchars($vin) . '</p>';
    $content .= '<p><strong>Search Date:</strong> ' . date('Y-m-d H:i:s') . '</p>';
    
    $content .= '<h2>Search Results</h2>';
    
    if (isset($searchData['data']) && is_array($searchData['data'])) {
        $data = $searchData['data'];
        
        if (isset($data['transactionId'])) {
            $content .= '<p><strong>Transaction ID:</strong> ' . htmlspecialchars($data['transactionId']) . '</p>';
        }
        
        if (isset($data['vehicle'])) {
            $vehicle = $data['vehicle'];
            $content .= '<h3>Vehicle Details</h3>';
            $content .= '<table class="details-table">';
            
            if (isset($vehicle['vin'])) {
                $content .= '<tr><td>VIN</td><td>' . htmlspecialchars($vehicle['vin']) . '</td></tr>';
            }
            
            if (isset($vehicle['make'])) {
                $content .= '<tr><td>Make</td><td>' . htmlspecialchars($vehicle['make']) . '</td></tr>';
            }
            
            if (isset($vehicle['model'])) {
                $content .= '<tr><td>Model</td><td>' . htmlspecialchars($vehicle['model']) . '</td></tr>';
            }
            
            if (isset($vehicle['year'])) {
                $content .= '<tr><td>Year</td><td>' . htmlspecialchars($vehicle['year']) . '</td></tr>';
            }
            
            if (isset($vehicle['bodyType'])) {
                $content .= '<tr><td>Body Type</td><td>' . htmlspecialchars($vehicle['bodyType']) . '</td></tr>';
            }
            
            if (isset($vehicle['color'])) {
                $content .= '<tr><td>Color</td><td>' . htmlspecialchars($vehicle['color']) . '</td></tr>';
            }
            
            $content .= '</table>';
        }
        
        if (isset($data['ppsr'])) {
            $ppsr = $data['ppsr'];
            $content .= '<h3>PPSR Information</h3>';
            
            if (isset($ppsr['securityInterests'])) {
                $content .= '<h4>Security Interests</h4>';
                
                if (count($ppsr['securityInterests']) > 0) {
                    $content .= '<table class="security-table">';
                    $content .= '<tr><th>Registration Number</th><th>Type</th><th>Status</th><th>Date</th></tr>';
                    
                    foreach ($ppsr['securityInterests'] as $interest) {
                        $content .= '<tr>';
                        $content .= '<td>' . (isset($interest['registrationNumber']) ? htmlspecialchars($interest['registrationNumber']) : 'N/A') . '</td>';
                        $content .= '<td>' . (isset($interest['type']) ? htmlspecialchars($interest['type']) : 'N/A') . '</td>';
                        $content .= '<td>' . (isset($interest['status']) ? htmlspecialchars($interest['status']) : 'N/A') . '</td>';
                        $content .= '<td>' . (isset($interest['date']) ? htmlspecialchars($interest['date']) : 'N/A') . '</td>';
                        $content .= '</tr>';
                    }
                    
                    $content .= '</table>';
                } else {
                    $content .= '<p>No security interests found.</p>';
                }
            }
            
            if (isset($ppsr['writtenOff'])) {
                $content .= '<h4>Written Off Status</h4>';
                
                if ($ppsr['writtenOff'] === true) {
                    $content .= '<p class="alert alert-warning">This vehicle has been reported as written off.</p>';
                    
                    if (isset($ppsr['writtenOffDetails'])) {
                        $content .= '<table class="details-table">';
                        foreach ($ppsr['writtenOffDetails'] as $key => $value) {
                            $content .= '<tr><td>' . htmlspecialchars(ucfirst($key)) . '</td><td>' . htmlspecialchars($value) . '</td></tr>';
                        }
                        $content .= '</table>';
                    }
                } else {
                    $content .= '<p class="alert alert-success">This vehicle has not been reported as written off.</p>';
                }
            }
            
            if (isset($ppsr['stolen'])) {
                $content .= '<h4>Stolen Status</h4>';
                
                if ($ppsr['stolen'] === true) {
                    $content .= '<p class="alert alert-danger">This vehicle has been reported as stolen.</p>';
                    
                    if (isset($ppsr['stolenDetails'])) {
                        $content .= '<table class="details-table">';
                        foreach ($ppsr['stolenDetails'] as $key => $value) {
                            $content .= '<tr><td>' . htmlspecialchars(ucfirst($key)) . '</td><td>' . htmlspecialchars($value) . '</td></tr>';
                        }
                        $content .= '</table>';
                    }
                } else {
                    $content .= '<p class="alert alert-success">This vehicle has not been reported as stolen.</p>';
                }
            }
        }
        
        if (isset($data['transactionId'])) {
            $content .= '<div class="certificate-section">';
            $content .= '<h3>PPSR Certificate</h3>';
            $content .= '<p>You can download the official PPSR certificate for this search.</p>';
            $content .= '<a href="download_certificate.php?transaction_id=' . htmlspecialchars($data['transactionId']) . '" class="btn btn-primary">Download Certificate</a>';
            $content .= '</div>';
        }
    } else {
        $content .= '<p class="alert alert-danger">No data available or invalid response format.</p>';
        $content .= '<pre>' . print_r($searchData, true) . '</pre>';
    }
    
    $content .= '</div>';
    
    return $content;
}
?>
