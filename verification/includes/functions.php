<?php
/**
 * Common Functions
 * 
 * This file contains common functions used throughout the PPSR website.
 */

if (!function_exists('sanitizeInput')) {
    /**
     * Sanitize user input
     * 
     * @param string $input The input to sanitize
     * @return string The sanitized input
     */
    function sanitizeInput($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
}
?>
