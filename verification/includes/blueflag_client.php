<?php
/**
 * BlueFlag API Client
 * 
 * This class provides methods to interact with the BlueFlag API for PPSR searches.
 * It supports both VIN and registration plate searches.
 */

class BlueFlagClient {
    private $apiUrl;
    private $apiKey;
    private $useRealData;
    
    /**
     * Constructor
     */
    public function __construct() {
        if (defined('BLUEFLAG_API_SANDBOX_URL') && defined('BLUEFLAG_API_SANDBOX_KEY')) {
            $this->apiUrl = BLUEFLAG_API_SANDBOX_URL;
            $this->apiKey = BLUEFLAG_API_SANDBOX_KEY;
        } else {
            $this->apiUrl = 'https://sandbox.blueflag.com.au';
            $this->apiKey = 'secret_SANDBOX_ReWePO37E71NISMvrnFX31tuWQdCZAJG9omwV815_o-Q8AAh6UG6';
        }
        
        $this->useRealData = defined('USE_REAL_API_DATA') ? USE_REAL_API_DATA : 0;
    }
    
    /**
     * Search by VIN
     * 
     * @param string $vin The Vehicle Identification Number
     * @return array The search result
     */
    public function searchByVin($vin) {
        if (!$this->useRealData) {
            return $this->getMockVinData($vin);
        }
        
        try {
            $endpoint = '/api/v1/ppsr/search/vin';
            $data = [
                'vin' => $vin
            ];
            
            return $this->makeApiRequest($endpoint, $data);
        } catch (Exception $e) {
            error_log("BlueFlag API VIN search error: " . $e->getMessage());
            return [
                'success' => false,
                'error' => 'An error occurred while searching by VIN: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Search by registration plate
     * 
     * @param string $rego The registration plate number
     * @param string $state The state or territory
     * @return array The search result
     */
    public function searchByRego($rego, $state) {
        if (!$this->useRealData) {
            return $this->getMockRegoData($rego, $state);
        }
        
        try {
            $endpoint = '/api/v1/ppsr/search/rego';
            $data = [
                'rego' => $rego,
                'state' => $state
            ];
            
            return $this->makeApiRequest($endpoint, $data);
        } catch (Exception $e) {
            error_log("BlueFlag API rego search error: " . $e->getMessage());
            return [
                'success' => false,
                'error' => 'An error occurred while searching by registration: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Make API request to BlueFlag
     * 
     * @param string $endpoint The API endpoint
     * @param array $data The request data
     * @return array The API response
     */
    private function makeApiRequest($endpoint, $data) {
        $url = $this->apiUrl . $endpoint;
        
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ]);
        
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        
        $caBundlePaths = [
            '/etc/ssl/certs/ca-certificates.crt', // Debian/Ubuntu
            '/etc/pki/tls/certs/ca-bundle.crt',   // RHEL/CentOS
            '/etc/ssl/ca-bundle.pem',             // OpenSUSE
            '/usr/local/share/certs/ca-root-nss.crt', // FreeBSD
            '/usr/local/etc/openssl/cert.pem',    // macOS Homebrew
            '/usr/local/etc/openssl@1.1/cert.pem' // macOS Homebrew alternate
        ];
        
        foreach ($caBundlePaths as $path) {
            if (file_exists($path)) {
                curl_setopt($ch, CURLOPT_CAINFO, $path);
                break;
            }
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception("cURL Error: $error");
        }
        
        curl_close($ch);
        
        $responseData = json_decode($response, true);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            return [
                'success' => true,
                'data' => $responseData
            ];
        } else {
            $errorMessage = isset($responseData['error']) ? $responseData['error'] : 'Unknown API error';
            return [
                'success' => false,
                'error' => "API Error ($httpCode): $errorMessage",
                'raw_response' => $response
            ];
        }
    }
    
    /**
     * Get mock data for VIN search
     * 
     * @param string $vin The Vehicle Identification Number
     * @return array The mock search result
     */
    private function getMockVinData($vin) {
        $vinHash = md5($vin);
        $hashChars = str_split($vinHash);
        
        $makes = ['Toyota', 'Honda', 'Ford', 'Mazda', 'Hyundai', 'Kia', 'Nissan', 'Subaru'];
        $models = ['Corolla', 'Civic', 'Ranger', 'CX-5', 'i30', 'Sportage', 'X-Trail', 'Forester'];
        $years = ['2018', '2019', '2020', '2021', '2022'];
        $engines = ['1.5L', '1.8L', '2.0L', '2.5L', '3.0L'];
        $transmissions = ['Automatic', 'Manual', 'CVT'];
        $bodyTypes = ['Sedan', 'Hatchback', 'SUV', 'Ute', 'Wagon'];
        $colors = ['White', 'Silver', 'Black', 'Blue', 'Red', 'Grey'];
        
        $makeIndex = hexdec($hashChars[0]) % count($makes);
        $modelIndex = hexdec($hashChars[1]) % count($models);
        $yearIndex = hexdec($hashChars[2]) % count($years);
        $engineIndex = hexdec($hashChars[3]) % count($engines);
        $transmissionIndex = hexdec($hashChars[4]) % count($transmissions);
        $bodyTypeIndex = hexdec($hashChars[5]) % count($bodyTypes);
        $colorIndex = hexdec($hashChars[6]) % count($colors);
        
        $isStolen = hexdec($hashChars[7]) % 20 === 0; // 5% chance of being stolen
        $isWrittenOff = hexdec($hashChars[8]) % 10 === 0; // 10% chance of being written off
        
        $hasSecurityInterests = hexdec($hashChars[9]) % 3 === 0; // 33% chance of having security interests
        
        $securityInterests = [];
        if ($hasSecurityInterests) {
            $securedParties = ['ABC Finance', 'XYZ Bank', 'Car Loans R Us', 'Finance Corp'];
            $numInterests = (hexdec($hashChars[10]) % 3) + 1; // 1-3 security interests
            
            for ($i = 0; $i < $numInterests; $i++) {
                $partyIndex = (hexdec($hashChars[11 + $i]) % count($securedParties));
                $registrationDate = date('Y-m-d', strtotime('-' . (hexdec($hashChars[12 + $i]) % 36) . ' months'));
                $expiryDate = date('Y-m-d', strtotime('+' . (hexdec($hashChars[13 + $i]) % 60 + 12) . ' months'));
                
                $securityInterests[] = [
                    'secured_party' => $securedParties[$partyIndex],
                    'registration_date' => $registrationDate,
                    'expiry_date' => $expiryDate
                ];
            }
        }
        
        return [
            'success' => true,
            'data' => [
                'vin' => $vin,
                'make' => $makes[$makeIndex],
                'model' => $models[$modelIndex],
                'year' => $years[$yearIndex],
                'engine' => $engines[$engineIndex],
                'transmission' => $transmissions[$transmissionIndex],
                'body_type' => $bodyTypes[$bodyTypeIndex],
                'color' => $colors[$colorIndex],
                'stolen' => $isStolen,
                'written_off' => $isWrittenOff,
                'security_interests' => $securityInterests
            ]
        ];
    }
    
    /**
     * Get mock data for registration plate search
     * 
     * @param string $rego The registration plate number
     * @param string $state The state or territory
     * @return array The mock search result
     */
    private function getMockRegoData($rego, $state) {
        $regoHash = md5($rego . $state);
        $hashChars = str_split($regoHash);
        
        $makes = ['Toyota', 'Honda', 'Ford', 'Mazda', 'Hyundai', 'Kia', 'Nissan', 'Subaru'];
        $models = ['Corolla', 'Civic', 'Ranger', 'CX-5', 'i30', 'Sportage', 'X-Trail', 'Forester'];
        $years = ['2018', '2019', '2020', '2021', '2022'];
        $engines = ['1.5L', '1.8L', '2.0L', '2.5L', '3.0L'];
        $transmissions = ['Automatic', 'Manual', 'CVT'];
        $bodyTypes = ['Sedan', 'Hatchback', 'SUV', 'Ute', 'Wagon'];
        $colors = ['White', 'Silver', 'Black', 'Blue', 'Red', 'Grey'];
        
        $makeIndex = hexdec($hashChars[0]) % count($makes);
        $modelIndex = hexdec($hashChars[1]) % count($models);
        $yearIndex = hexdec($hashChars[2]) % count($years);
        $engineIndex = hexdec($hashChars[3]) % count($engines);
        $transmissionIndex = hexdec($hashChars[4]) % count($transmissions);
        $bodyTypeIndex = hexdec($hashChars[5]) % count($bodyTypes);
        $colorIndex = hexdec($hashChars[6]) % count($colors);
        
        $isStolen = hexdec($hashChars[7]) % 20 === 0; // 5% chance of being stolen
        $isWrittenOff = hexdec($hashChars[8]) % 10 === 0; // 10% chance of being written off
        
        $hasSecurityInterests = hexdec($hashChars[9]) % 3 === 0; // 33% chance of having security interests
        
        $securityInterests = [];
        if ($hasSecurityInterests) {
            $securedParties = ['ABC Finance', 'XYZ Bank', 'Car Loans R Us', 'Finance Corp'];
            $numInterests = (hexdec($hashChars[10]) % 3) + 1; // 1-3 security interests
            
            for ($i = 0; $i < $numInterests; $i++) {
                $partyIndex = (hexdec($hashChars[11 + $i]) % count($securedParties));
                $registrationDate = date('Y-m-d', strtotime('-' . (hexdec($hashChars[12 + $i]) % 36) . ' months'));
                $expiryDate = date('Y-m-d', strtotime('+' . (hexdec($hashChars[13 + $i]) % 60 + 12) . ' months'));
                
                $securityInterests[] = [
                    'secured_party' => $securedParties[$partyIndex],
                    'registration_date' => $registrationDate,
                    'expiry_date' => $expiryDate
                ];
            }
        }
        
        return [
            'success' => true,
            'data' => [
                'rego' => $rego,
                'state' => $state,
                'make' => $makes[$makeIndex],
                'model' => $models[$modelIndex],
                'year' => $years[$yearIndex],
                'engine' => $engines[$engineIndex],
                'transmission' => $transmissions[$transmissionIndex],
                'body_type' => $bodyTypes[$bodyTypeIndex],
                'color' => $colors[$colorIndex],
                'stolen' => $isStolen,
                'written_off' => $isWrittenOff,
                'security_interests' => $securityInterests
            ]
        ];
    }
}
?>
