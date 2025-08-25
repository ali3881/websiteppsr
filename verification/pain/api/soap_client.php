<?php
/**
 * SOAP Client Handler for PPSR API
 * This file handles direct SOAP API interactions
 */
require_once '../config/config.php';

// Check if this file is being accessed directly
if (basename($_SERVER['PHP_SELF']) === 'soap_client.php') {
    // Return error response
    header('Content-Type: application/json');
    echo json_encode([
        'status' => false,
        'message' => 'Direct access not allowed'
    ]);
    exit;
}

/**
 * Initialize SOAP client with PPSR credentials
 * 
 * @return SoapClient Configured SOAP client
 */
function initSoapClient() {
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
        $soapClient = new SoapClient(PPSR_API_ENDPOINT . '/wsdl', $options);
        
        // Set SOAP headers for authentication
        $authHeader = new SoapHeader(
            'http://schemas.ppsr.gov.au/2011/04/data',
            'AuthenticationHeader',
            [
                'AccountNumber' => PPSR_ACCOUNT_NUMBER,
                'Username' => PPSR_USERNAME,
                'Password' => PPSR_PASSWORD
            ]
        );
        
        $soapClient->__setSoapHeaders([$authHeader]);
        
        return $soapClient;
    } catch (SoapFault $e) {
        // Log the error
        $logger = new Logger($db);
        $logger->logError('SOAP Client Initialization Failed', [
            'error' => $e->getMessage(),
            'code' => $e->getCode()
        ]);
        
        throw new Exception('Failed to initialize SOAP client: ' . $e->getMessage());
    }
}

/**
 * Make SOAP request to search by VIN
 * 
 * @param SoapClient $client SOAP client
 * @param string $vin Vehicle Identification Number
 * @param string $email Email for notification
 * @return mixed SOAP response
 */
function searchByVIN($client, $vin, $email) {
    // Sanitize VIN
    $vin = preg_replace('/[^A-Z0-9]/i', '', strtoupper($vin));
    
    // Prepare request parameters
    $params = [
        'SearchBySerialNumberRequestMessage' => [
            'SerialNumber' => $vin,
            'SerialNumberType' => 'VIN',
            'IncludeSummary' => true,
            'IncludeDetails' => true,
            'Email' => $email
        ]
    ];
    
    // Call SOAP method
    return $client->SearchBySerialNumber($params);
}

/**
 * Make SOAP request to search by chassis number
 * 
 * @param SoapClient $client SOAP client
 * @param string $chassisNumber Chassis number
 * @param string $email Email for notification
 * @return mixed SOAP response
 */
function searchByChassisNumber($client, $chassisNumber, $email) {
    // Sanitize chassis number
    $chassisNumber = preg_replace('/[^A-Z0-9]/i', '', strtoupper($chassisNumber));
    
    // Prepare request parameters
    $params = [
        'SearchBySerialNumberRequestMessage' => [
            'SerialNumber' => $chassisNumber,
            'SerialNumberType' => 'CHASSIS',
            'IncludeSummary' => true,
            'IncludeDetails' => true,
            'Email' => $email
        ]
    ];
    
    // Call SOAP method
    return $client->SearchBySerialNumber($params);
}

/**
 * Make SOAP request to retrieve a specific registration by ID
 * 
 * @param SoapClient $client SOAP client
 * @param string $registrationNumber Registration number
 * @return mixed SOAP response
 */
function getRegistrationDetails($client, $registrationNumber) {
    // Prepare request parameters
    $params = [
        'RetrieveRegistrationRequestMessage' => [
            'RegistrationNumber' => $registrationNumber
        ]
    ];
    
    // Call SOAP method
    return $client->RetrieveRegistration($params);
}

/**
 * Make SOAP request to ping the PPSR service (for checking connectivity)
 * 
 * @param SoapClient $client SOAP client
 * @return mixed SOAP response
 */
function pingPPSRService($client) {
    // Prepare request parameters
    $params = [
        'PingRequestMessage' => [
            'Echo' => 'PPSR Check connectivity test'
        ]
    ];
    
    // Call SOAP method
    return $client->Ping($params);
}
