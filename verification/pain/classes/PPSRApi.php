<?php
/**
 * PPSR API Integration Class
 * Handles SOAP API interactions with the PPSR service
 */
class PPSRApi {
    private $db;
    private $logger;
    private $soapClient;
    private $accountName;
    private $accountNumber;
    private $username;
    private $password;
    private $apiEndpoint;
    
    /**
     * Constructor
     * 
     * @param Database $db Database connection
     * @param Logger $logger Logger instance
     */
    public function __construct($db, $logger) {
        $this->db = $db;
        $this->logger = $logger;
        
        // Set API credentials
        $this->accountName = PPSR_ACCOUNT_NAME;
        $this->accountNumber = PPSR_ACCOUNT_NUMBER;
        $this->username = PPSR_USERNAME;
        $this->password = PPSR_PASSWORD;
        $this->apiEndpoint = PPSR_API_ENDPOINT;
        
        // Initialize SOAP client
        $this->initializeSoapClient();
    }
    
    /**
     * Initialize SOAP client
     */
    private function initializeSoapClient() {
        try {
            // SOAP client options
            $options = [
                'trace' => 1,
                'exceptions' => true,
                'cache_wsdl' => WSDL_CACHE_NONE,
                'connection_timeout' => 30,
                'features' => SOAP_SINGLE_ELEMENT_ARRAYS
            ];
            
            // Create SOAP client
            $this->soapClient = new SoapClient($this->apiEndpoint . '/wsdl', $options);
            
            // Set SOAP headers for authentication
            $authHeader = new SoapHeader(
                'http://schemas.ppsr.gov.au/2011/04/data',
                'AuthenticationHeader',
                [
                    'AccountNumber' => $this->accountNumber,
                    'Username' => $this->username,
                    'Password' => $this->password
                ]
            );
            
            $this->soapClient->__setSoapHeaders([$authHeader]);
        } catch (SoapFault $e) {
            $this->logger->logError('SOAP Client Initialization Failed', [
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
            throw new Exception('Failed to initialize SOAP client: ' . $e->getMessage());
        }
    }
    
    /**
     * Search by VIN
     * 
     * @param int $userId User ID
     * @param string $vin Vehicle Identification Number
     * @return array Search result data
     */
    public function searchByVIN($userId, $vin) {
        // Sanitize VIN
        $vin = preg_replace('/[^A-Z0-9]/i', '', strtoupper($vin));
        
        try {
            // Create search record
            $searchId = $this->createSearchRecord($userId, 'VIN', $vin);
            
            // Prepare request parameters
            $params = [
                'SearchBySerialNumberRequestMessage' => [
                    'SerialNumber' => $vin,
                    'SerialNumberType' => 'VIN',
                    'IncludeSummary' => true,
                    'IncludeDetails' => true,
                    'Email' => $this->getAdminEmail()
                ]
            ];
            
            // Log request
            $this->logger->logApiRequest($searchId, $params);
            
            // Call SOAP method
            $response = $this->soapClient->SearchBySerialNumber($params);
            
            // Log response
            $this->logger->logApiResponse($searchId, $response);
            
            // Process and save results
            $result = $this->processResponse($searchId, $response);
            
            return [
                'status' => true,
                'search_id' => $searchId,
                'data' => $result
            ];
            
        } catch (SoapFault $e) {
            // Log error
            $this->logger->logApiError($searchId ?? null, $e->getMessage(), $e->getCode());
            
            // Update search status if search record was created
            if (isset($searchId)) {
                $this->updateSearchStatus($searchId, 'failed');
                
                // Save error in results
                $this->saveSearchResult($searchId, null, $e->getCode(), $e->getMessage());
            }
            
            return [
                'status' => false,
                'message' => 'API Error: ' . $e->getMessage(),
                'search_id' => $searchId ?? null
            ];
        } catch (Exception $e) {
            // Log general exception
            $this->logger->logError('Search Process Error', [
                'search_id' => $searchId ?? null,
                'error' => $e->getMessage()
            ]);
            
            return [
                'status' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'search_id' => $searchId ?? null
            ];
        }
    }
    
    /**
     * Create search record in database
     * 
     * @param int $userId User ID
     * @param string $searchType Type of search (VIN, etc.)
     * @param string $searchValue Search value
     * @return int Search ID
     */
    private function createSearchRecord($userId, $searchType, $searchValue) {
        $sql = "INSERT INTO searches (user_id, search_type, search_value, status) VALUES (?, ?, ?, 'pending')";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iss", $userId, $searchType, $searchValue);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to create search record: ' . $stmt->error);
        }
        
        return $this->db->getLastId();
    }
    
    /**
     * Update search status
     * 
     * @param int $searchId Search ID
     * @param string $status New status
     * @param string $apiReference API reference ID (optional)
     * @return bool Success or failure
     */
    private function updateSearchStatus($searchId, $status, $apiReference = null) {
        $sql = "UPDATE searches SET status = ?";
        $params = [$status];
        $types = "s";
        
        if ($apiReference !== null) {
            $sql .= ", api_reference = ?";
            $params[] = $apiReference;
            $types .= "s";
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $searchId;
        $types .= "i";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        
        return $stmt->execute();
    }
    
    /**
     * Save search result to database
     * 
     * @param int $searchId Search ID
     * @param string $rawResponse Raw API response
     * @param string $responseCode Response code
     * @param string $responseMessage Response message
     * @return int Result ID
     */
    private function saveSearchResult($searchId, $rawResponse, $responseCode, $responseMessage) {
        $sql = "INSERT INTO search_results (search_id, raw_response, response_code, response_message) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("isss", $searchId, $rawResponse, $responseCode, $responseMessage);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to save search result: ' . $stmt->error);
        }
        
        return $this->db->getLastId();
    }
    
    /**
     * Process API response
     * 
     * @param int $searchId Search ID
     * @param object $response SOAP response
     * @return array Processed data
     */
    private function processResponse($searchId, $response) {
        // Convert response to JSON for storage
        $rawResponse = json_encode($response);
        
        // Extract reference number and status
        $apiReference = $response->SearchBySerialNumberResponseMessage->RegistrationNumber ?? '';
        $responseCode = $response->SearchBySerialNumberResponseMessage->StatusCode ?? '';
        $responseMessage = $response->SearchBySerialNumberResponseMessage->StatusDescription ?? '';
        
        // Update search status
        $this->updateSearchStatus(
            $searchId, 
            ($responseCode === '0' || $responseCode === 0) ? 'completed' : 'failed',
            $apiReference
        );
        
        // Save result
        $this->saveSearchResult($searchId, $rawResponse, $responseCode, $responseMessage);
        
        // Extract and process relevant data
        $processedData = $this->extractDataFromResponse($response);
        
        return $processedData;
    }
    
    /**
     * Extract relevant data from API response
     * 
     * @param object $response SOAP response
     * @return array Processed data
     */
    private function extractDataFromResponse($response) {
        // Initialize data structure
        $data = [
            'status_code' => $response->SearchBySerialNumberResponseMessage->StatusCode ?? '',
            'status_description' => $response->SearchBySerialNumberResponseMessage->StatusDescription ?? '',
            'registration_number' => $response->SearchBySerialNumberResponseMessage->RegistrationNumber ?? '',
            'search_date' => date('Y-m-d H:i:s'),
            'vehicle' => [
                'vin' => '',
                'make' => '',
                'model' => '',
                'year' => '',
                'color' => '',
                'registration' => '',
                'engine_number' => ''
            ],
            'registrations' => [],
            'has_security_interest' => false,
            'summary' => ''
        ];
        
        // If response contains error
        if ($data['status_code'] !== '0' && $data['status_code'] !== 0) {
            return $data;
        }
        
        // Extract vehicle details
        if (isset($response->SearchBySerialNumberResponseMessage->VehicleDetails)) {
            $vehicle = $response->SearchBySerialNumberResponseMessage->VehicleDetails;
            $data['vehicle'] = [
                'vin' => $vehicle->VIN ?? '',
                'make' => $vehicle->Make ?? '',
                'model' => $vehicle->Model ?? '',
                'year' => $vehicle->Year ?? '',
                'color' => $vehicle->Color ?? '',
                'registration' => $vehicle->Registration ?? '',
                'engine_number' => $vehicle->EngineNumber ?? ''
            ];
        }
        
        // Extract registrations
        if (isset($response->SearchBySerialNumberResponseMessage->Registrations) && 
            is_array($response->SearchBySerialNumberResponseMessage->Registrations)) {
            
            foreach ($response->SearchBySerialNumberResponseMessage->Registrations as $reg) {
                $registration = [
                    'registration_number' => $reg->RegistrationNumber ?? '',
                    'registration_date' => $reg->RegistrationDate ?? '',
                    'expiry_date' => $reg->ExpiryDate ?? '',
                    'secured_party' => $reg->SecuredParty ?? '',
                    'collateral_description' => $reg->CollateralDescription ?? '',
                    'has_pmsi' => $reg->PMSI ?? false,
                    'type' => $reg->RegistrationType ?? ''
                ];
                
                $data['registrations'][] = $registration;
                
                // If any registration exists, set security interest flag
                $data['has_security_interest'] = true;
            }
        }
        
        // Generate summary
        $data['summary'] = $this->generateSearchSummary($data);
        
        return $data;
    }
    
    /**
     * Generate search summary
     * 
     * @param array $data Processed data
     * @return string Summary text
     */
    private function generateSearchSummary($data) {
        $summary = "";
        
        // Add vehicle information
        if (!empty($data['vehicle']['vin'])) {
            $vehicle = $data['vehicle'];
            $summary .= "Vehicle: " . $vehicle['year'] . " " . $vehicle['make'] . " " . $vehicle['model'] . "\n";
            $summary .= "VIN: " . $vehicle['vin'] . "\n";
            
            if (!empty($vehicle['engine_number'])) {
                $summary .= "Engine Number: " . $vehicle['engine_number'] . "\n";
            }
            
            if (!empty($vehicle['registration'])) {
                $summary .= "Registration: " . $vehicle['registration'] . "\n";
            }
            
            $summary .= "\n";
        }
        
        // Security interest information
        if ($data['has_security_interest']) {
            $summary .= "SECURITY INTEREST REGISTERED\n\n";
            $summary .= "This vehicle has " . count($data['registrations']) . " registration(s) against it.\n\n";
            
            foreach ($data['registrations'] as $index => $reg) {
                $summary .= "Registration " . ($index + 1) . ":\n";
                $summary .= "Registration Number: " . $reg['registration_number'] . "\n";
                $summary .= "Registration Date: " . $reg['registration_date'] . "\n";
                $summary .= "Secured Party: " . $reg['secured_party'] . "\n";
                
                if (!empty($reg['collateral_description'])) {
                    $summary .= "Collateral Description: " . $reg['collateral_description'] . "\n";
                }
                
                $summary .= "PMSI: " . ($reg['has_pmsi'] ? "Yes" : "No") . "\n\n";
            }
            
            $summary .= "RECOMMENDATION: This vehicle has security interests registered against it. ";
            $summary .= "Contact the secured party before purchasing this vehicle.\n";
        } else {
            $summary .= "NO SECURITY INTEREST REGISTERED\n\n";
            $summary .= "No registrations found for this vehicle in the PPSR database.\n";
        }
        
        return $summary;
    }
    
    /**
     * Get admin email from settings
     * 
     * @return string Admin email
     */
    private function getAdminEmail() {
        $sql = "SELECT setting_value FROM settings WHERE setting_key = 'admin_email'";
        $result = $this->db->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['setting_value'];
        }
        
        // Default email if not found in settings
        return 'admin@ppsrcheck.com.au';
    }
    
    /**
     * Get search result by ID
     * 
     * @param int $searchId Search ID
     * @return array|false Search result data or false
     */
    public function getSearchResult($searchId) {
        $sql = "SELECT sr.*, s.search_value, s.search_type, s.status, s.api_reference 
                FROM search_results sr
                JOIN searches s ON sr.search_id = s.id
                WHERE sr.search_id = ?
                ORDER BY sr.created_at DESC
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $searchId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        $row = $result->fetch_assoc();
        
        // Decode raw response if it exists
        if (!empty($row['raw_response'])) {
            $data = json_decode($row['raw_response'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $row['data'] = $data;
            }
        }
        
        return $row;
    }
}
