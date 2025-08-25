<?php
/**
 * Payment class for handling payment processing and management
 */
class Payment {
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
     * Create a payment intent for Stripe
     * 
     * @param int $userId User ID
     * @param int $searchId Search ID (optional)
     * @param float $amount Amount to charge
     * @param string $currency Currency code (default AUD)
     * @return array Payment intent data
     */
    public function createPaymentIntent($userId, $searchId = null, $amount = null, $currency = 'AUD') {
        // If amount is not provided, use default search price
        if ($amount === null) {
            $amount = SEARCH_PRICE;
        }
        
        // Convert to cents for Stripe
        $amountInCents = round($amount * 100);
        
        try {
            // Initialize Stripe
            $this->initializeStripe();
            
            // Create payment intent
            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => $amountInCents,
                'currency' => $currency,
                'metadata' => [
                    'user_id' => $userId,
                    'search_id' => $searchId,
                    'source' => 'ppsr_check'
                ],
                'description' => $searchId ? "PPSR Check - Search #$searchId" : "PPSR Check - Credit Purchase",
                'receipt_email' => $this->getUserEmail($userId)
            ]);
            
            // Save payment record
            $this->savePayment($userId, $searchId, $amount, $currency, 'stripe', $paymentIntent->id, 'pending');
            
            return [
                'status' => true,
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id
            ];
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return [
                'status' => false,
                'message' => 'Stripe error: ' . $e->getMessage()
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'message' => 'Payment error: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Process Stripe webhook event
     * 
     * @param string $payload Webhook payload
     * @param string $sigHeader Signature header
     * @return array Processing status
     */
    public function processStripeWebhook($payload, $sigHeader) {
        try {
            // Initialize Stripe
            $this->initializeStripe();
            
            // Verify webhook signature
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sigHeader,
                STRIPE_WEBHOOK_SECRET
            );
            
            // Handle the event
            switch ($event->type) {
                case 'payment_intent.succeeded':
                    $paymentIntent = $event->data->object;
                    $this->updatePaymentStatus($paymentIntent->id, 'completed');
                    break;
                    
                case 'payment_intent.payment_failed':
                    $paymentIntent = $event->data->object;
                    $this->updatePaymentStatus($paymentIntent->id, 'failed');
                    break;
                
                case 'charge.refunded':
                    $charge = $event->data->object;
                    $paymentIntentId = $charge->payment_intent;
                    $this->updatePaymentStatus($paymentIntentId, 'refunded');
                    break;
                    
                default:
                    // Unexpected event type
                    break;
            }
            
            return [
                'status' => true,
                'message' => 'Webhook processed successfully'
            ];
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            return [
                'status' => false,
                'message' => 'Invalid payload: ' . $e->getMessage()
            ];
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            // Invalid signature
            return [
                'status' => false,
                'message' => 'Invalid signature: ' . $e->getMessage()
            ];
        } catch (Exception $e) {
            // Other errors
            return [
                'status' => false,
                'message' => 'Error processing webhook: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Initialize Stripe with API keys
     */
    private function initializeStripe() {
        require_once ROOT_PATH . '/vendor/autoload.php';
        \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);
    }
    
    /**
     * Save payment record to database
     * 
     * @param int $userId User ID
     * @param int $searchId Search ID (optional)
     * @param float $amount Amount
     * @param string $currency Currency code
     * @param string $paymentMethod Payment method (stripe, etc.)
     * @param string $transactionId Transaction ID
     * @param string $status Payment status
     * @return int Payment ID
     */
    private function savePayment($userId, $searchId, $amount, $currency, $paymentMethod, $transactionId, $status) {
        $sql = "INSERT INTO payments (user_id, search_id, amount, currency, payment_method, transaction_id, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iidssss", $userId, $searchId, $amount, $currency, $paymentMethod, $transactionId, $status);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to save payment: ' . $stmt->error);
        }
        
        return $this->db->getLastId();
    }
    
    /**
     * Update payment status
     * 
     * @param string $transactionId Transaction ID
     * @param string $status New status
     * @return bool Success or failure
     */
    public function updatePaymentStatus($transactionId, $status) {
        $sql = "UPDATE payments SET status = ? WHERE transaction_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ss", $status, $transactionId);
        
        return $stmt->execute();
    }
    
    /**
     * Get user email by ID
     * 
     * @param int $userId User ID
     * @return string User email
     */
    private function getUserEmail($userId) {
        $sql = "SELECT email FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            return $user['email'];
        }
        
        return '';
    }
    
    /**
     * Get payment by ID
     * 
     * @param int $paymentId Payment ID
     * @return array|false Payment data or false
     */
    public function getById($paymentId) {
        $sql = "SELECT p.*, u.first_name, u.last_name, u.email 
                FROM payments p
                JOIN users u ON p.user_id = u.id
                WHERE p.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $paymentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
    
    /**
     * Get payments by user ID
     * 
     * @param int $userId User ID
     * @param int $limit Results per page
     * @param int $offset Pagination offset
     * @return array Payments data
     */
    public function getByUserId($userId, $limit = 10, $offset = 0) {
        $sql = "SELECT p.*, s.search_type, s.search_value 
                FROM payments p
                LEFT JOIN searches s ON p.search_id = s.id
                WHERE p.user_id = ?
                ORDER BY p.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iii", $userId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $payments = [];
        while ($row = $result->fetch_assoc()) {
            $payments[] = $row;
        }
        
        return $payments;
    }
    
    /**
     * Count user payments (for pagination)
     * 
     * @param int $userId User ID
     * @return int Total count
     */
    public function countByUserId($userId) {
        $sql = "SELECT COUNT(*) as total FROM payments WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['total'];
    }
    
    /**
     * Get all payments (for admin)
     * 
     * @param int $limit Results per page
     * @param int $offset Pagination offset
     * @param string $search Search term
     * @return array Payments data
     */
    public function getAllPayments($limit = 20, $offset = 0, $search = '') {
        $sql = "SELECT p.*, u.first_name, u.last_name, u.email, s.search_type, s.search_value
                FROM payments p
                JOIN users u ON p.user_id = u.id
                LEFT JOIN searches s ON p.search_id = s.id";
        $params = [];
        $types = "";
        
        if (!empty($search)) {
            $sql .= " WHERE p.transaction_id LIKE ? OR u.email LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR s.search_value LIKE ?";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm];
            $types = "sssss";
        }
        
        $sql .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= "ii";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $payments = [];
        while ($row = $result->fetch_assoc()) {
            $payments[] = $row;
        }
        
        return $payments;
    }
    
    /**
     * Count total payments (for pagination)
     * 
     * @param string $search Search term
     * @return int Total count
     */
    public function countAllPayments($search = '') {
        $sql = "SELECT COUNT(*) as total 
                FROM payments p
                JOIN users u ON p.user_id = u.id
                LEFT JOIN searches s ON p.search_id = s.id";
        $params = [];
        $types = "";
        
        if (!empty($search)) {
            $sql .= " WHERE p.transaction_id LIKE ? OR u.email LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR s.search_value LIKE ?";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm];
            $types = "sssss";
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
     * Get payment statistics (for admin dashboard)
     * 
     * @return array Statistics data
     */
    public function getStatistics() {
        $stats = [
            'total_revenue' => 0,
            'completed_payments' => 0,
            'failed_payments' => 0,
            'pending_payments' => 0,
            'today_revenue' => 0,
            'week_revenue' => 0,
            'month_revenue' => 0
        ];
        
        // Total completed payments and revenue
        $sql = "SELECT COUNT(*) as count, SUM(amount) as total FROM payments WHERE status = 'completed'";
        $result = $this->db->query($sql);
        if ($row = $result->fetch_assoc()) {
            $stats['total_revenue'] = $row['total'] ?: 0;
            $stats['completed_payments'] = $row['count'] ?: 0;
        }
        
        // Failed payments
        $sql = "SELECT COUNT(*) as count FROM payments WHERE status = 'failed'";
        $result = $this->db->query($sql);
        if ($row = $result->fetch_assoc()) {
            $stats['failed_payments'] = $row['count'] ?: 0;
        }
        
        // Pending payments
        $sql = "SELECT COUNT(*) as count FROM payments WHERE status = 'pending'";
        $result = $this->db->query($sql);
        if ($row = $result->fetch_assoc()) {
            $stats['pending_payments'] = $row['count'] ?: 0;
        }
        
        // Today's revenue
        $sql = "SELECT SUM(amount) as total FROM payments WHERE status = 'completed' AND DATE(created_at) = CURDATE()";
        $result = $this->db->query($sql);
        if ($row = $result->fetch_assoc()) {
            $stats['today_revenue'] = $row['total'] ?: 0;
        }
        
        // This week's revenue
        $sql = "SELECT SUM(amount) as total FROM payments WHERE status = 'completed' AND YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1)";
        $result = $this->db->query($sql);
        if ($row = $result->fetch_assoc()) {
            $stats['week_revenue'] = $row['total'] ?: 0;
        }
        
        // This month's revenue
        $sql = "SELECT SUM(amount) as total FROM payments WHERE status = 'completed' AND YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())";
        $result = $this->db->query($sql);
        if ($row = $result->fetch_assoc()) {
            $stats['month_revenue'] = $row['total'] ?: 0;
        }
        
        return $stats;
    }
    
    /**
     * Check if a payment exists and is completed for a search
     * 
     * @param int $searchId Search ID
     * @return bool True if paid, false otherwise
     */
    public function isSearchPaid($searchId) {
        $sql = "SELECT id FROM payments WHERE search_id = ? AND status = 'completed'";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $searchId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->num_rows > 0;
    }
    
    /**
     * Process refund
     * 
     * @param int $paymentId Payment ID
     * @param float $amount Amount to refund (null for full refund)
     * @return array Refund status
     */
    public function processRefund($paymentId, $amount = null) {
        // Get payment data
        $payment = $this->getById($paymentId);
        if (!$payment) {
            return [
                'status' => false,
                'message' => 'Payment not found.'
            ];
        }
        
        // Check if payment is completed
        if ($payment['status'] !== 'completed') {
            return [
                'status' => false,
                'message' => 'Only completed payments can be refunded.'
            ];
        }
        
        try {
            // Initialize Stripe
            $this->initializeStripe();
            
            // Process refund
            $refund = \Stripe\Refund::create([
                'payment_intent' => $payment['transaction_id'],
                'amount' => $amount ? round($amount * 100) : null, // Convert to cents for Stripe
                'reason' => 'requested_by_customer'
            ]);
            
            // Update payment status
            $this->updatePaymentStatus($payment['transaction_id'], 'refunded');
            
            return [
                'status' => true,
                'message' => 'Refund processed successfully.',
                'refund_id' => $refund->id
            ];
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return [
                'status' => false,
                'message' => 'Stripe error: ' . $e->getMessage()
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'message' => 'Refund error: ' . $e->getMessage()
            ];
        }
    }
}
