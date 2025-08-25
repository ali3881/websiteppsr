<?php
/**
 * Admin Check Functions
 * 
 * This file contains functions to check if a user is an admin.
 * It directly checks if the user's email is admin@example.com.
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if a user is an admin
 * 
 * @param int $userId User ID to check
 * @return bool True if user is admin, false otherwise
 */
function isAdmin($userId = null) {
    if ($userId === null && isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
    }
    
    if (isset($_SESSION['user_email']) && $_SESSION['user_email'] === 'admin@example.com') {
        return true;
    }
    
    if ($userId !== null) {
        require_once 'config.php';
        global $conn;
        
        if (isset($conn) && $conn) {
            try {
                $stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("i", $userId);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result && $result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        return ($row['email'] === 'admin@example.com');
                    }
                }
            } catch (Exception $e) {
                error_log('Error in isAdmin function: ' . $e->getMessage());
                return false;
            }
        }
    }
    
    return false;
}
