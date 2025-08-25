<?php
/**
 * Search class for managing search records
 */
class Search {
    private $db;
    
    /**
     * Constructor
     * 
     * @param Database $db Database connection
     */
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Get search by ID
     * 
     * @param int $searchId Search ID
     * @return array|false Search data or false
     */
    public function getById($searchId) {
        $sql = "SELECT s.*, u.first_name, u.last_name, u.email 
                FROM searches s
                JOIN users u ON s.user_id = u.id
                WHERE s.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $searchId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
    
    /**
     * Get searches by user ID
     * 
     * @param int $userId User ID
     * @param int $limit Results per page
     * @param int $offset Pagination offset
     * @return array Searches data
     */
    public function getByUserId($userId, $limit = 10, $offset = 0) {
        $sql = "SELECT s.*, 
                (SELECT COUNT(*) FROM reports r WHERE r.search_id = s.id) as report_count
                FROM searches s
                WHERE s.user_id = ?
                ORDER BY s.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iii", $userId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $searches = [];
        while ($row = $result->fetch_assoc()) {
            $searches[] = $row;
        }
        
        return $searches;
    }
    
    /**
     * Count user searches (for pagination)
     * 
     * @param int $userId User ID
     * @return int Total count
     */
    public function countByUserId($userId) {
        $sql = "SELECT COUNT(*) as total FROM searches WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['total'];
    }
    
    /**
     * Get all searches (for admin)
     * 
     * @param int $limit Results per page
     * @param int $offset Pagination offset
     * @param string $search Search term
     * @return array Searches data
     */
    public function getAllSearches($limit = 20, $offset = 0, $search = '') {
        $sql = "SELECT s.*, u.first_name, u.last_name, u.email
                FROM searches s
                JOIN users u ON s.user_id = u.id";
        $params = [];
        $types = "";
        
        if (!empty($search)) {
            $sql .= " WHERE s.search_value LIKE ? OR u.email LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
            $types = "ssss";
        }
        
        $sql .= " ORDER BY s.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= "ii";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $searches = [];
        while ($row = $result->fetch_assoc()) {
            $searches[] = $row;
        }
        
        return $searches;
    }
    
    /**
     * Count total searches (for pagination)
     * 
     * @param string $search Search term
     * @return int Total count
     */
    public function countAllSearches($search = '') {
        $sql = "SELECT COUNT(*) as total 
                FROM searches s
                JOIN users u ON s.user_id = u.id";
        $params = [];
        $types = "";
        
        if (!empty($search)) {
            $sql .= " WHERE s.search_value LIKE ? OR u.email LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
            $types = "ssss";
        }
        
        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['total'];
    }
    
    /**
     * Get search statistics (for admin dashboard)
     * 
     * @return array Statistics data
     */
    public function getStatistics() {
        $stats = [
            'total_searches' => 0,
            'completed_searches' => 0,
            'failed_searches' => 0,
            'pending_searches' => 0,
            'today_searches' => 0,
            'week_searches' => 0,
            'month_searches' => 0
        ];
        
        // Total searches
        $sql = "SELECT COUNT(*) as total FROM searches";
        $result = $this->db->query($sql);
        if ($row = $result->fetch_assoc()) {
            $stats['total_searches'] = $row['total'];
        }
        
        // Searches by status
        $sql = "SELECT status, COUNT(*) as count FROM searches GROUP BY status";
        $result = $this->db->query($sql);
        while ($row = $result->fetch_assoc()) {
            switch ($row['status']) {
                case 'completed':
                    $stats['completed_searches'] = $row['count'];
                    break;
                case 'failed':
                    $stats['failed_searches'] = $row['count'];
                    break;
                case 'pending':
                    $stats['pending_searches'] = $row['count'];
                    break;
            }
        }
        
        // Today's searches
        $sql = "SELECT COUNT(*) as count FROM searches WHERE DATE(created_at) = CURDATE()";
        $result = $this->db->query($sql);
        if ($row = $result->fetch_assoc()) {
            $stats['today_searches'] = $row['count'];
        }
        
        // This week's searches
        $sql = "SELECT COUNT(*) as count FROM searches WHERE YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1)";
        $result = $this->db->query($sql);
        if ($row = $result->fetch_assoc()) {
            $stats['week_searches'] = $row['count'];
        }
        
        // This month's searches
        $sql = "SELECT COUNT(*) as count FROM searches WHERE YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())";
        $result = $this->db->query($sql);
        if ($row = $result->fetch_assoc()) {
            $stats['month_searches'] = $row['count'];
        }
        
        return $stats;
    }
    
    /**
     * Get search result data
     * 
     * @param int $searchId Search ID
     * @return array|false Result data or false
     */
    public function getResultData($searchId) {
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
        
        // Process raw response
        if (!empty($row['raw_response'])) {
            $data = json_decode($row['raw_response'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $row['data'] = $data;
            }
        }
        
        return $row;
    }
    
    /**
     * Check if a search belongs to a user
     * 
     * @param int $searchId Search ID
     * @param int $userId User ID
     * @return bool True if search belongs to user
     */
    public function belongsToUser($searchId, $userId) {
        $sql = "SELECT id FROM searches WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $searchId, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->num_rows > 0;
    }
    
    /**
     * Delete a search and its related data
     * 
     * @param int $searchId Search ID
     * @return bool Success or failure
     */
    public function deleteSearch($searchId) {
        // Start transaction
        $this->db->beginTransaction();
        
        try {
            // Delete reports
            $sql = "DELETE FROM reports WHERE search_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $searchId);
            $stmt->execute();
            
            // Delete search results
            $sql = "DELETE FROM search_results WHERE search_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $searchId);
            $stmt->execute();
            
            // Delete api logs
            $sql = "DELETE FROM api_logs WHERE search_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $searchId);
            $stmt->execute();
            
            // Delete payments related to this search
            $sql = "UPDATE payments SET search_id = NULL WHERE search_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $searchId);
            $stmt->execute();
            
            // Delete the search
            $sql = "DELETE FROM searches WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $searchId);
            $stmt->execute();
            
            // Commit transaction
            $this->db->commit();
            
            return true;
        } catch (Exception $e) {
            // Rollback transaction
            $this->db->rollback();
            
            return false;
        }
    }
}
