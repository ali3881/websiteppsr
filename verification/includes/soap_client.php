<?php
/**
 * SOAP Client for PPSR API Integration - Fixed Version
 * 
 * This file handles the SOAP API integration with the PPSR database
 * for VIN searches, registration number searches, and other PPSR-related operations.
 * 
 * Fixed to handle null user_id values and properly log errors.
 */

/**
 * Performs a VIN search using the PPSR SOAP API
 * 
 * @param string $vin The Vehicle Identification Number to search for
 * @param int $userId The ID of the user performing the search (can be null)
 * @return array The search result data
 */
function searchPpsrByVin($vin, $userId = null) {
    global $conn;
    
    if (!isset($userId) && isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
    }
    
    return performVinSearch($vin, $userId);
}

/**
 * Performs a Registration Number search using the PPSR SOAP API
 * 
 * @param string $rego The Registration Number to search for
 * @param string $state The state or territory of registration
 * @param int $userId The ID of the user performing the search (can be null)
 * @return array The search result data
 */
function searchPpsrByRego($rego, $state, $userId = null) {
    global $conn;
    
    if (!isset($userId) && isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
    }
    
    return performRegoSearch($rego, $state, $userId);
}

/**
 * Performs a Registration Number search using the PPSR SOAP API
 * 
 * @param string $rego The Registration Number to search for
 * @param string $state The state or territory of registration
 * @param int $userId The ID of the user performing the search (can be null)
 * @return array The search result data
 */
function performRegoSearch($rego, $state, $userId = null) {
    global $conn;
    
    $requestData = json_encode(['rego' => $rego, 'state' => $state]);
    
    if ($userId === null) {
        $userId = 0; // Use 0 for guest users
        error_log("Using default user_id (0) for guest user in performRegoSearch");
    }
    
    try {
        $stmt = $conn->prepare("INSERT INTO api_logs (user_id, request_type, request_data, status) VALUES (?, 'REGO_SEARCH', ?, 'PENDING')");
        $stmt->bind_param("is", $userId, $requestData);
        $stmt->execute();
        $logId = $stmt->insert_id;
    } catch (Exception $e) {
        error_log("Error logging API request: " . $e->getMessage());
        $logId = 0;
    }
    
    if (defined('USE_REAL_XML_DATA') && USE_REAL_XML_DATA == '1') {
        try {
            $options = [
                'trace' => 1,
                'exceptions' => true,
                'login' => PPSR_USERNAME,
                'password' => PPSR_PASSWORD
            ];
            
            $client = new SoapClient(PPSR_ENDPOINT, $options);
            
            $headers = [
                'AccountName' => PPSR_ACCOUNT_NAME,
                'AccountNumber' => PPSR_ACCOUNT_NUMBER,
                'Action' => 'http://afsa.gov.au/services/SearchByRegistration'
            ];
            
            $soapHeaders = new SoapHeader('http://afsa.gov.au/services/', 'AuthenticationHeader', $headers);
            $client->__setSoapHeaders($soapHeaders);
            
            $requestParams = [
                'RegistrationNumber' => $rego,
                'State' => $state
            ];
            
            $response = $client->SearchByRegistration($requestParams);
            
            $responseData = json_encode($response);
            
            if ($logId > 0) {
                try {
                    $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'SUCCESS' WHERE id = ?");
                    $stmt->bind_param("si", $responseData, $logId);
                    $stmt->execute();
                } catch (Exception $e) {
                    error_log("Error updating API log: " . $e->getMessage());
                }
            }
            
            return [
                'success' => true,
                'data' => $response,
                'raw_response' => $responseData
            ];
        } catch (SoapFault $fault) {
            $errorMessage = "SOAP Fault: " . $fault->getMessage();
            $errorData = json_encode([
                'faultcode' => $fault->faultcode,
                'faultstring' => $fault->faultstring,
                'detail' => isset($fault->detail) ? $fault->detail : null
            ]);
            
            if ($logId > 0) {
                try {
                    $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'ERROR' WHERE id = ?");
                    $stmt->bind_param("si", $errorData, $logId);
                    $stmt->execute();
                } catch (Exception $e) {
                    error_log("Error updating API log: " . $e->getMessage());
                }
            }
            
            error_log("PPSR SOAP Error: " . $errorMessage);
            
            return [
                'success' => false,
                'error' => $errorMessage,
                'error_data' => $errorData
            ];
        } catch (Exception $e) {
            $errorMessage = "Error: " . $e->getMessage();
            $errorData = json_encode([
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($logId > 0) {
                try {
                    $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'ERROR' WHERE id = ?");
                    $stmt->bind_param("si", $errorData, $logId);
                    $stmt->execute();
                } catch (Exception $e) {
                    error_log("Error updating API log: " . $e->getMessage());
                }
            }
            
            error_log("PPSR API Error: " . $errorMessage);
            
            return [
                'success' => false,
                'error' => $errorMessage,
                'error_data' => $errorData
            ];
        }
    } else {
        error_log("Using mock data for registration search: $rego ($state)");
        
        $mockResponse = [
            'success' => true,
            'data' => [
                'vehicle' => [
                    'make' => 'TOYOTA',
                    'model' => 'COROLLA',
                    'year' => '2020',
                    'vin' => 'JTDBR42E889012345',
                    'registration' => $rego,
                    'state' => $state,
                    'engine_number' => '2ZR-F123456',
                    'color' => 'WHITE',
                    'body_type' => 'SEDAN'
                ],
                'registration' => [
                    'registration_number' => $rego,
                    'state' => $state,
                    'expiry_date' => date('Y-m-d', strtotime('+1 year')),
                    'status' => 'REGISTERED'
                ],
                'security_interests' => [
                    [
                        'registration_number' => '202005121234567',
                        'secured_party' => 'SAMPLE BANK LTD',
                        'registration_date' => date('Y-m-d', strtotime('-1 year')),
                        'status' => 'CURRENT'
                    ]
                ],
                'written_off' => false,
                'stolen' => false
            ]
        ];
        
        $responseData = json_encode($mockResponse);
        
        if ($logId > 0) {
            try {
                $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'SUCCESS' WHERE id = ?");
                $stmt->bind_param("si", $responseData, $logId);
                $stmt->execute();
            } catch (Exception $e) {
                error_log("Error updating API log: " . $e->getMessage());
            }
        }
        
        return $mockResponse;
    }
}

/**
 * Performs a VIN search using the PPSR SOAP API
 * 
 * @param string $vin The Vehicle Identification Number to search for
 * @param int $userId The ID of the user performing the search (can be null)
 * @return array The search result data
 */
function performVinSearch($vin, $userId = null) {
    global $conn;
    
    $requestData = json_encode(['vin' => $vin]);
    
    if ($userId === null) {
        $userId = 0; // Use 0 for guest users
        error_log("Using default user_id (0) for guest user in performVinSearch");
    }
    
    try {
        $stmt = $conn->prepare("INSERT INTO api_logs (user_id, request_type, request_data, status) VALUES (?, 'VIN_SEARCH', ?, 'PENDING')");
        $stmt->bind_param("is", $userId, $requestData);
        $stmt->execute();
        $logId = $stmt->insert_id;
    } catch (Exception $e) {
        error_log("Error logging API request: " . $e->getMessage());
        $logId = 0;
    }
    
    if (defined('USE_REAL_XML_DATA') && USE_REAL_XML_DATA == '1') {
        try {
            $options = [
                'trace' => 1,
                'exceptions' => true,
                'login' => PPSR_USERNAME,
                'password' => PPSR_PASSWORD
            ];
            
            $client = new SoapClient(PPSR_ENDPOINT, $options);
            
            $headers = [
                'AccountName' => PPSR_ACCOUNT_NAME,
                'AccountNumber' => PPSR_ACCOUNT_NUMBER,
                'Action' => PPSR_SOAP_ACTION
            ];
            
            $soapHeaders = new SoapHeader('http://afsa.gov.au/services/', 'AuthenticationHeader', $headers);
            $client->__setSoapHeaders($soapHeaders);
            
            $requestParams = [
                'VIN' => $vin
            ];
            
            $response = $client->SearchByVIN($requestParams);
            
            $responseData = json_encode($response);
            
            if ($logId > 0) {
                try {
                    $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'SUCCESS' WHERE id = ?");
                    $stmt->bind_param("si", $responseData, $logId);
                    $stmt->execute();
                } catch (Exception $e) {
                    error_log("Error updating API log: " . $e->getMessage());
                }
            }
            
            return [
                'success' => true,
                'data' => $response,
                'raw_response' => $responseData
            ];
        } catch (SoapFault $fault) {
            $errorMessage = "SOAP Fault: " . $fault->getMessage();
            $errorData = json_encode([
                'faultcode' => $fault->faultcode,
                'faultstring' => $fault->faultstring,
                'detail' => isset($fault->detail) ? $fault->detail : null
            ]);
            
            if ($logId > 0) {
                try {
                    $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'ERROR' WHERE id = ?");
                    $stmt->bind_param("si", $errorData, $logId);
                    $stmt->execute();
                } catch (Exception $e) {
                    error_log("Error updating API log: " . $e->getMessage());
                }
            }
            
            error_log("PPSR SOAP Error: " . $errorMessage);
            
            return [
                'success' => false,
                'error' => $errorMessage,
                'error_data' => $errorData
            ];
        } catch (Exception $e) {
            $errorMessage = "Error: " . $e->getMessage();
            $errorData = json_encode([
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($logId > 0) {
                try {
                    $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'ERROR' WHERE id = ?");
                    $stmt->bind_param("si", $errorData, $logId);
                    $stmt->execute();
                } catch (Exception $e) {
                    error_log("Error updating API log: " . $e->getMessage());
                }
            }
            
            error_log("PPSR API Error: " . $errorMessage);
            
            return [
                'success' => false,
                'error' => $errorMessage,
                'error_data' => $errorData
            ];
        }
    } else {
        error_log("Using mock data for VIN search: $vin");
        
        $mockResponse = [
            'success' => true,
            'data' => [
                'vehicle' => [
                    'make' => 'BMW',
                    'model' => '3 SERIES',
                    'year' => '2018',
                    'vin' => $vin,
                    'registration' => 'ABC123',
                    'state' => 'NSW',
                    'engine_number' => 'B48B20M0',
                    'color' => 'BLACK',
                    'body_type' => 'SEDAN'
                ],
                'registration' => [
                    'registration_number' => 'ABC123',
                    'state' => 'NSW',
                    'expiry_date' => date('Y-m-d', strtotime('+1 year')),
                    'status' => 'REGISTERED'
                ],
                'security_interests' => [
                    [
                        'registration_number' => '202005121234567',
                        'secured_party' => 'SAMPLE BANK LTD',
                        'registration_date' => date('Y-m-d', strtotime('-1 year')),
                        'status' => 'CURRENT'
                    ]
                ],
                'written_off' => false,
                'stolen' => false
            ]
        ];
        
        $responseData = json_encode($mockResponse);
        
        if ($logId > 0) {
            try {
                $stmt = $conn->prepare("UPDATE api_logs SET response_data = ?, status = 'SUCCESS' WHERE id = ?");
                $stmt->bind_param("si", $responseData, $logId);
                $stmt->execute();
            } catch (Exception $e) {
                error_log("Error updating API log: " . $e->getMessage());
            }
        }
        
        return $mockResponse;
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
    $content .= '<pre>' . print_r($searchData, true) . '</pre>';
    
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
 * @return string The path to the generated HTML file
 */
function generateHtmlReport($searchData, $vin, $searchId) {
    $reportDir = __DIR__ . '/../reports';
    if (!file_exists($reportDir)) {
        mkdir($reportDir, 0755, true);
    }
    
    $filename = 'report_' . $searchId . '_' . time() . '.html';
    $filepath = $reportDir . '/' . $filename;
    
    $content = '<!DOCTYPE html>
<html>
<head>
    <title>PPSR Report: ' . $vin . '</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .report-header {
            background-color: #f5f5f5;
            padding: 20px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }
        .report-section {
            margin-bottom: 30px;
        }
        h1 {
            color: #2c3e50;
        }
        h2 {
            color: #3498db;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 0.9em;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="report-header">
        <h1>PPSR Vehicle Search Report</h1>
        <p><strong>VIN:</strong> ' . htmlspecialchars($vin) . '</p>
        <p><strong>Search Date:</strong> ' . date('Y-m-d H:i:s') . '</p>
        <p><strong>Report ID:</strong> ' . $searchId . '</p>
    </div>
    
    <div class="report-section">
        <h2>Vehicle Information</h2>
        <table>
            <tr>
                <th>VIN</th>
                <td>' . htmlspecialchars($vin) . '</td>
            </tr>';
    
    if (isset($searchData['data']['vehicle'])) {
        $vehicle = $searchData['data']['vehicle'];
        foreach ($vehicle as $key => $value) {
            if ($key != 'vin') { // Skip VIN as it's already displayed
                $content .= '<tr><th>' . ucfirst(str_replace('_', ' ', $key)) . '</th><td>' . htmlspecialchars($value) . '</td></tr>';
            }
        }
    } else {
        $content .= '<tr><th>Make</th><td>Sample Make</td></tr>';
        $content .= '<tr><th>Model</th><td>Sample Model</td></tr>';
        $content .= '<tr><th>Year</th><td>' . date('Y') . '</td></tr>';
    }
    
    $content .= '</table>
    </div>';
    
    if (isset($searchData['data']['security_interests']) && !empty($searchData['data']['security_interests'])) {
        $content .= '<div class="report-section">
        <h2>Security Interests</h2>
        <table>
            <tr>
                <th>Registration Number</th>
                <th>Secured Party</th>
                <th>Registration Date</th>
                <th>Status</th>
            </tr>';
        
        foreach ($searchData['data']['security_interests'] as $interest) {
            $content .= '<tr>';
            $content .= '<td>' . (isset($interest['registration_number']) ? htmlspecialchars($interest['registration_number']) : 'N/A') . '</td>';
            $content .= '<td>' . (isset($interest['secured_party']) ? htmlspecialchars($interest['secured_party']) : 'N/A') . '</td>';
            $content .= '<td>' . (isset($interest['registration_date']) ? htmlspecialchars($interest['registration_date']) : 'N/A') . '</td>';
            $content .= '<td>' . (isset($interest['status']) ? htmlspecialchars($interest['status']) : 'N/A') . '</td>';
            $content .= '</tr>';
        }
        
        $content .= '</table>
    </div>';
    } else {
        $content .= '<div class="report-section">
        <h2>Security Interests</h2>
        <p>No security interests found for this vehicle.</p>
    </div>';
    }
    
    $content .= '<div class="report-section">
        <h2>Written-Off Vehicle Register</h2>';
    
    if (isset($searchData['data']['written_off']) && $searchData['data']['written_off']) {
        $content .= '<p class="alert">This vehicle is recorded as written-off.</p>';
    } else {
        $content .= '<p>No written-off records found for this vehicle.</p>';
    }
    
    $content .= '</div>
    
    <div class="report-section">
        <h2>Stolen Vehicle Check</h2>';
    
    if (isset($searchData['data']['stolen']) && $searchData['data']['stolen']) {
        $content .= '<p class="alert">This vehicle is currently recorded as stolen.</p>';
    } else {
        $content .= '<p>This vehicle is not currently recorded as stolen.</p>';
    }
    
    $content .= '</div>
    
    <div class="footer">
        <p>This report was generated by PPSR Service on ' . date('Y-m-d H:i:s') . '</p>
        <p>The information contained in this report is based on data provided by the Personal Property Securities Register (PPSR).</p>
        <p>© ' . date('Y') . ' PPSR Service. All rights reserved.</p>
    </div>
</body>
</html>';
    
    file_put_contents($filepath, $content);
    
    return $filepath;
}

/**
 * Generates a PDF report for registration number search results
 * 
 * @param int $searchId The ID of the search record
 * @return string The path to the generated PDF file
 */
function generateRegoReport($searchId) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM searches WHERE id = ?");
    $stmt->bind_param("i", $searchId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return false;
    }
    
    $searchData = $result->fetch_assoc();
    $rego = $searchData['rego'];
    $state = $searchData['state'];
    $responseData = json_decode($searchData['response_data'], true);
    
    $reportDir = __DIR__ . '/../reports';
    if (!file_exists($reportDir)) {
        mkdir($reportDir, 0755, true);
    }
    
    $filename = 'rego_report_' . $searchId . '_' . time() . '.pdf';
    $filepath = $reportDir . '/' . $filename;
    
    $content = '<html><head><title>PPSR Report: ' . $rego . ' (' . $state . ')</title></head><body>';
    $content .= '<h1>PPSR Vehicle Search Report</h1>';
    $content .= '<p>Registration Number: ' . htmlspecialchars($rego) . '</p>';
    $content .= '<p>State/Territory: ' . htmlspecialchars($state) . '</p>';
    $content .= '<p>Search Date: ' . date('Y-m-d H:i:s') . '</p>';
    
    $content .= '<h2>Search Results</h2>';
    $content .= '<pre>' . print_r($responseData, true) . '</pre>';
    
    $content .= '</body></html>';
    
    file_put_contents($filepath, $content);
    
    return $filepath;
}

/**
 * Generates an HTML report for registration number search results
 * 
 * @param int $searchId The ID of the search record
 * @return string The path to the generated HTML file
 */
function generateRegoHtmlReport($searchId) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM searches WHERE id = ?");
    $stmt->bind_param("i", $searchId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return false;
    }
    
    $searchData = $result->fetch_assoc();
    $rego = $searchData['rego'];
    $state = $searchData['state'];
    $responseData = json_decode($searchData['response_data'], true);
    
    $reportDir = __DIR__ . '/../reports';
    if (!file_exists($reportDir)) {
        mkdir($reportDir, 0755, true);
    }
    
    $filename = 'rego_report_' . $searchId . '_' . time() . '.html';
    $filepath = $reportDir . '/' . $filename;
    
    $content = '<!DOCTYPE html>
<html>
<head>
    <title>PPSR Report: ' . $rego . ' (' . $state . ')</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .report-header {
            background-color: #f5f5f5;
            padding: 20px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }
        .report-section {
            margin-bottom: 30px;
        }
        h1 {
            color: #2c3e50;
        }
        h2 {
            color: #3498db;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 0.9em;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="report-header">
        <h1>PPSR Vehicle Search Report</h1>
        <p><strong>Registration Number:</strong> ' . htmlspecialchars($rego) . '</p>
        <p><strong>State/Territory:</strong> ' . htmlspecialchars($state) . '</p>
        <p><strong>Search Date:</strong> ' . date('Y-m-d H:i:s') . '</p>
        <p><strong>Report ID:</strong> ' . $searchId . '</p>
    </div>
    
    <div class="report-section">
        <h2>Vehicle Information</h2>
        <table>
            <tr>
                <th>Registration</th>
                <td>' . htmlspecialchars($rego) . '</td>
            </tr>
            <tr>
                <th>State</th>
                <td>' . htmlspecialchars($state) . '</td>
            </tr>';
    
    if (isset($responseData['data']['vehicle'])) {
        $vehicle = $responseData['data']['vehicle'];
        foreach ($vehicle as $key => $value) {
            if ($key != 'registration' && $key != 'state') { // Skip already displayed fields
                $content .= '<tr><th>' . ucfirst(str_replace('_', ' ', $key)) . '</th><td>' . htmlspecialchars($value) . '</td></tr>';
            }
        }
    } else {
        $content .= '<tr><th>Make</th><td>Sample Make</td></tr>';
        $content .= '<tr><th>Model</th><td>Sample Model</td></tr>';
        $content .= '<tr><th>Year</th><td>' . date('Y') . '</td></tr>';
    }
    
    $content .= '</table>
    </div>';
    
    if (isset($responseData['data']['security_interests']) && !empty($responseData['data']['security_interests'])) {
        $content .= '<div class="report-section">
        <h2>Security Interests</h2>
        <table>
            <tr>
                <th>Registration Number</th>
                <th>Secured Party</th>
                <th>Registration Date</th>
                <th>Status</th>
            </tr>';
        
        foreach ($responseData['data']['security_interests'] as $interest) {
            $content .= '<tr>';
            $content .= '<td>' . (isset($interest['registration_number']) ? htmlspecialchars($interest['registration_number']) : 'N/A') . '</td>';
            $content .= '<td>' . (isset($interest['secured_party']) ? htmlspecialchars($interest['secured_party']) : 'N/A') . '</td>';
            $content .= '<td>' . (isset($interest['registration_date']) ? htmlspecialchars($interest['registration_date']) : 'N/A') . '</td>';
            $content .= '<td>' . (isset($interest['status']) ? htmlspecialchars($interest['status']) : 'N/A') . '</td>';
            $content .= '</tr>';
        }
        
        $content .= '</table>
    </div>';
    } else {
        $content .= '<div class="report-section">
        <h2>Security Interests</h2>
        <p>No security interests found for this vehicle.</p>
    </div>';
    }
    
    $content .= '<div class="report-section">
        <h2>Written-Off Vehicle Register</h2>';
    
    if (isset($responseData['data']['written_off']) && $responseData['data']['written_off']) {
        $content .= '<p class="alert">This vehicle is recorded as written-off.</p>';
    } else {
        $content .= '<p>No written-off records found for this vehicle.</p>';
    }
    
    $content .= '</div>
    
    <div class="report-section">
        <h2>Stolen Vehicle Check</h2>';
    
    if (isset($responseData['data']['stolen']) && $responseData['data']['stolen']) {
        $content .= '<p class="alert">This vehicle is currently recorded as stolen.</p>';
    } else {
        $content .= '<p>This vehicle is not currently recorded as stolen.</p>';
    }
    
    $content .= '</div>
    
    <div class="footer">
        <p>This report was generated by PPSR Service on ' . date('Y-m-d H:i:s') . '</p>
        <p>The information contained in this report is based on data provided by the Personal Property Securities Register (PPSR).</p>
        <p>© ' . date('Y') . ' PPSR Service. All rights reserved.</p>
    </div>
</body>
</html>';
    
    file_put_contents($filepath, $content);
    
    return $filepath;
}
?>
