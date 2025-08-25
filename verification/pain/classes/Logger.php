<?php
/**
 * Logger class for handling application logging
 */
class Logger {
    private $db;
    private $logDir;
    
    /**
     * Constructor
     * 
     * @param Database $db Database connection
     */
    public function __construct($db) {
        $this->db = $db;
        $this->logDir = ROOT_PATH . '/logs';
        
        // Create logs directory if it doesn't exist
        if (!file_exists($this->logDir)) {
            mkdir($this->logDir, 0755, true);
        }
    }
    
    /**
     * Log API request to database and file
     * 
     * @param int $searchId Search ID
     * @param array $requestData Request data
     * @return bool Success or failure
     */
    public function logApiRequest($searchId, $requestData) {
        try {
            // Convert request data to JSON
            $requestJson = json_encode($requestData);
            
            // Log to database
            $sql = "INSERT INTO api_logs (search_id, request_data, created_at) VALUES (?, ?, NOW())";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("is", $searchId, $requestJson);
            $stmt->execute();
            
            // Log to file
            $logEntry = date('Y-m-d H:i:s') . " | SEARCH ID: $searchId | REQUEST: $requestJson\n";
            $this->writeToLogFile('api_requests.log', $logEntry);
            
            return true;
        } catch (Exception $e) {
            $this->logError('API Request Logging Failed', [
                'search_id' => $searchId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
    
    /**
     * Log API response to database and file
     * 
     * @param int $searchId Search ID
     * @param mixed $responseData Response data
     * @param int $statusCode Status code (optional)
     * @return bool Success or failure
     */
    public function logApiResponse($searchId, $responseData, $statusCode = null) {
        try {
            // Convert response data to JSON
            $responseJson = json_encode($responseData);
            
            // Log to database
            $sql = "UPDATE api_logs SET response_data = ?, status_code = ? WHERE search_id = ? ORDER BY id DESC LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("sis", $responseJson, $statusCode, $searchId);
            $stmt->execute();
            
            // Log to file
            $logEntry = date('Y-m-d H:i:s') . " | SEARCH ID: $searchId | RESPONSE CODE: $statusCode | RESPONSE: $responseJson\n";
            $this->writeToLogFile('api_responses.log', $logEntry);
            
            return true;
        } catch (Exception $e) {
            $this->logError('API Response Logging Failed', [
                'search_id' => $searchId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
    
    /**
     * Log API error to database and file
     * 
     * @param int $searchId Search ID
     * @param string $errorMessage Error message
     * @param int $errorCode Error code
     * @return bool Success or failure
     */
    public function logApiError($searchId, $errorMessage, $errorCode = null) {
        try {
            // Log to database
            $sql = "UPDATE api_logs SET error_message = ?, status_code = ? WHERE search_id = ? ORDER BY id DESC LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("sis", $errorMessage, $errorCode, $searchId);
            $stmt->execute();
            
            // If no rows updated, insert a new log entry
            if ($this->db->getAffectedRows() == 0) {
                $sql = "INSERT INTO api_logs (search_id, error_message, status_code, created_at) VALUES (?, ?, ?, NOW())";
                $stmt = $this->db->prepare($sql);
                $stmt->bind_param("isi", $searchId, $errorMessage, $errorCode);
                $stmt->execute();
            }
            
            // Log to file
            $logEntry = date('Y-m-d H:i:s') . " | SEARCH ID: $searchId | ERROR CODE: $errorCode | ERROR: $errorMessage\n";
            $this->writeToLogFile('api_errors.log', $logEntry);
            
            return true;
        } catch (Exception $e) {
            // Log to file if database logging fails
            $logEntry = date('Y-m-d H:i:s') . " | SEARCH ID: $searchId | ERROR CODE: $errorCode | ERROR: $errorMessage | LOGGING ERROR: " . $e->getMessage() . "\n";
            $this->writeToLogFile('api_errors.log', $logEntry);
            return false;
        }
    }
    
    /**
     * Log general application error
     * 
     * @param string $message Error message
     * @param array $context Additional context data
     * @return bool Success or failure
     */
    public function logError($message, $context = []) {
        try {
            // Convert context to JSON
            $contextJson = json_encode($context);
            
            // Log to file
            $logEntry = date('Y-m-d H:i:s') . " | ERROR: $message | CONTEXT: $contextJson\n";
            $this->writeToLogFile('application_errors.log', $logEntry);
            
            return true;
        } catch (Exception $e) {
            // Attempt to write to emergency log
            try {
                $emergencyLog = date('Y-m-d H:i:s') . " | CRITICAL ERROR: Failed to log error - " . $e->getMessage() . "\n";
                $emergencyLog .= "Original error: $message | Context: " . json_encode($context) . "\n";
                $this->writeToLogFile('emergency.log', $emergencyLog);
            } catch (Exception $ex) {
                // Last resort: write to error_log
                error_log("PPSR Check critical logging failure: " . $e->getMessage());
            }
            
            return false;
        }
    }
    
    /**
     * Log payment activity
     * 
     * @param int $userId User ID
     * @param string $action Action performed
     * @param array $data Payment data
     * @return bool Success or failure
     */
    public function logPayment($userId, $action, $data = []) {
        try {
            // Convert data to JSON
            $dataJson = json_encode($data);
            
            // Log to file
            $logEntry = date('Y-m-d H:i:s') . " | USER ID: $userId | ACTION: $action | DATA: $dataJson\n";
            $this->writeToLogFile('payment_activity.log', $logEntry);
            
            return true;
        } catch (Exception $e) {
            $this->logError('Payment Logging Failed', [
                'user_id' => $userId,
                'action' => $action,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
    
    /**
     * Log user activity
     * 
     * @param int $userId User ID
     * @param string $action Action performed
     * @param array $data Additional data
     * @return bool Success or failure
     */
    public function logUserActivity($userId, $action, $data = []) {
        try {
            // Convert data to JSON
            $dataJson = json_encode($data);
            
            // Log to file
            $logEntry = date('Y-m-d H:i:s') . " | USER ID: $userId | ACTION: $action | DATA: $dataJson\n";
            $this->writeToLogFile('user_activity.log', $logEntry);
            
            return true;
        } catch (Exception $e) {
            $this->logError('User Activity Logging Failed', [
                'user_id' => $userId,
                'action' => $action,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
    
    /**
     * Write entry to log file
     * 
     * @param string $filename Log filename
     * @param string $data Log entry data
     * @return bool Success or failure
     */
    private function writeToLogFile($filename, $data) {
        $filePath = $this->logDir . '/' . $filename;
        
        // Append to log file
        if (file_put_contents($filePath, $data, FILE_APPEND | LOCK_EX) === false) {
            throw new Exception("Failed to write to log file: $filePath");
        }
        
        return true;
    }
    
    /**
     * Get API logs for a search
     * 
     * @param int $searchId Search ID
     * @return array Logs data
     */
    public function getApiLogsForSearch($searchId) {
        $sql = "SELECT * FROM api_logs WHERE search_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $searchId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
        
        return $logs;
    }
    
    /**
     * Get all API logs (for admin)
     * 
     * @param int $limit Results per page
     * @param int $offset Pagination offset
     * @return array Logs data
     */
    public function getAllApiLogs($limit = 100, $offset = 0) {
        $sql = "SELECT l.*, s.search_value, s.search_type, u.email AS user_email
                FROM api_logs l
                LEFT JOIN searches s ON l.search_id = s.id
                LEFT JOIN users u ON s.user_id = u.id
                ORDER BY l.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
        
        return $logs;
    }
    
    /**
     * Count total API logs (for pagination)
     * 
     * @return int Total count
     */
    public function countApiLogs() {
        $sql = "SELECT COUNT(*) as total FROM api_logs";
        $result = $this->db->query($sql);
        $row = $result->fetch_assoc();
        
        return $row['total'];
    }
}
