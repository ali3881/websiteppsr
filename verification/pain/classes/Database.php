<?php
/**
 * Database connection class for PostgreSQL
 */
class Database {
    private $conn;
    
    /**
     * Constructor - establishes database connection
     */
    public function __construct() {
        // Create PostgreSQL database connection
        try {
            $host = getenv('PGHOST');
            $port = getenv('PGPORT');
            $dbname = getenv('PGDATABASE');
            $user = getenv('PGUSER');
            $password = getenv('PGPASSWORD');
            
            $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password";
            $this->conn = new PDO($dsn);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Initialize database schema if it doesn't exist
            $this->initializeDatabase();
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    /**
     * Initialize database schema if tables don't exist
     */
    private function initializeDatabase() {
        try {
            // Create users table if it doesn't exist
            $this->conn->exec("CREATE TABLE IF NOT EXISTS users (
                id SERIAL PRIMARY KEY,
                first_name VARCHAR(100) NOT NULL,
                last_name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                phone VARCHAR(20),
                company VARCHAR(100),
                is_admin INTEGER NOT NULL DEFAULT 0,
                verification_token VARCHAR(255),
                is_verified INTEGER NOT NULL DEFAULT 0,
                reset_token VARCHAR(255),
                reset_token_expires TIMESTAMP,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            
            // Create searches table if it doesn't exist
            $this->conn->exec("CREATE TABLE IF NOT EXISTS searches (
                id SERIAL PRIMARY KEY,
                user_id INTEGER NOT NULL,
                search_type VARCHAR(50) NOT NULL,
                search_value VARCHAR(100) NOT NULL,
                status VARCHAR(20) NOT NULL DEFAULT 'pending',
                api_reference VARCHAR(100),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_searches_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )");
            
            // Create search_results table if it doesn't exist
            $this->conn->exec("CREATE TABLE IF NOT EXISTS search_results (
                id SERIAL PRIMARY KEY,
                search_id INTEGER NOT NULL,
                raw_response TEXT,
                response_code VARCHAR(50),
                response_message TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_search_results_search FOREIGN KEY (search_id) REFERENCES searches(id) ON DELETE CASCADE
            )");
            
            // Create reports table if it doesn't exist
            $this->conn->exec("CREATE TABLE IF NOT EXISTS reports (
                id SERIAL PRIMARY KEY,
                search_id INTEGER NOT NULL,
                report_type VARCHAR(10) NOT NULL,
                file_path VARCHAR(255),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_reports_search FOREIGN KEY (search_id) REFERENCES searches(id) ON DELETE CASCADE
            )");
            
            // Create payments table if it doesn't exist
            $this->conn->exec("CREATE TABLE IF NOT EXISTS payments (
                id SERIAL PRIMARY KEY,
                user_id INTEGER NOT NULL,
                search_id INTEGER,
                amount DECIMAL(10,2) NOT NULL,
                currency VARCHAR(3) NOT NULL DEFAULT 'AUD',
                payment_method VARCHAR(20) NOT NULL,
                transaction_id VARCHAR(100),
                status VARCHAR(20) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_payments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                CONSTRAINT fk_payments_search FOREIGN KEY (search_id) REFERENCES searches(id) ON DELETE SET NULL
            )");
            
            // Create api_logs table if it doesn't exist
            $this->conn->exec("CREATE TABLE IF NOT EXISTS api_logs (
                id SERIAL PRIMARY KEY,
                search_id INTEGER,
                request_data TEXT,
                response_data TEXT,
                status_code INTEGER,
                error_message TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_api_logs_search FOREIGN KEY (search_id) REFERENCES searches(id) ON DELETE SET NULL
            )");
            
            // Create settings table if it doesn't exist
            $this->conn->exec("CREATE TABLE IF NOT EXISTS settings (
                id SERIAL PRIMARY KEY,
                setting_key VARCHAR(100) NOT NULL UNIQUE,
                setting_value TEXT NOT NULL,
                setting_description TEXT,
                is_public INTEGER NOT NULL DEFAULT 0,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            
            // Check if settings table is empty, if so insert default settings
            $stmt = $this->conn->query("SELECT COUNT(*) as count FROM settings");
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row['count'] == 0) {
                // Insert default settings
                $defaultSettings = [
                    ['site_name', 'PPSR Check Australia', 'Website name', 1],
                    ['site_description', 'Australian Personal Property Securities Register Checks', 'Website description', 1],
                    ['admin_email', 'admin@ppsrcheck.com.au', 'Administrator email address', 0],
                    ['search_price', '25.00', 'Standard search price in AUD', 1],
                    ['ppsr_account_name', 'ppsrseccheck', 'PPSR API account name', 0],
                    ['ppsr_account_number', '101321866', 'PPSR API account number', 0],
                    ['ppsr_username', 'pps834', 'PPSR API username', 0],
                    ['ppsr_password', 'M4GZ3RPYLFN6', 'PPSR API password', 0],
                    ['ppsr_api_endpoint', 'https://api.ppsr.gov.au/api-gateway', 'PPSR API endpoint', 0],
                    ['stripe_public_key', '', 'Stripe public key', 0],
                    ['stripe_secret_key', '', 'Stripe secret key', 0],
                    ['stripe_webhook_secret', '', 'Stripe webhook secret', 0]
                ];
                
                foreach ($defaultSettings as $setting) {
                    $stmt = $this->conn->prepare("INSERT INTO settings (setting_key, setting_value, setting_description, is_public) VALUES (?, ?, ?, ?)");
                    // Type cast the is_public boolean to integer (0 or 1)
                    $stmt->bindParam(1, $setting[0], PDO::PARAM_STR);
                    $stmt->bindParam(2, $setting[1], PDO::PARAM_STR);
                    $stmt->bindParam(3, $setting[2], PDO::PARAM_STR);
                    $stmt->bindParam(4, $setting[3], PDO::PARAM_INT);
                    $stmt->execute();
                }
            }
        } catch (PDOException $e) {
            die("Database initialization failed: " . $e->getMessage());
        }
    }
    
    /**
     * Get PDO connection object
     * 
     * @return PDO
     */
    public function getConnection() {
        return $this->conn;
    }
    
    /**
     * Prepare a statement
     * 
     * @param string $sql SQL query with placeholders
     * @return PDOStatement
     */
    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }
    
    /**
     * Execute a query
     * 
     * @param string $sql SQL query
     * @return PDOStatement|bool Result object or boolean
     */
    public function query($sql) {
        return $this->conn->query($sql);
    }
    
    /**
     * Execute an SQL statement directly
     * 
     * @param string $sql SQL statement
     * @return int|bool Number of affected rows or boolean
     */
    public function exec($sql) {
        return $this->conn->exec($sql);
    }
    
    /**
     * Get last inserted ID
     * 
     * @return string Last inserted ID
     */
    public function getLastId() {
        return $this->conn->lastInsertId();
    }
    
    /**
     * Get affected rows count
     * This needs to be called on the PDOStatement, not the connection
     * 
     * @param PDOStatement $stmt Statement to get row count from
     * @return int Affected rows
     */
    public function getAffectedRows($stmt) {
        return $stmt->rowCount();
    }
    
    /**
     * Escape string using prepared statements
     * 
     * @param string $string String to escape
     * @return string Escaped string
     */
    public function escapeString($string) {
        $stmt = $this->conn->prepare("SELECT ? AS escaped");
        $stmt->execute([$string]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['escaped'];
    }
    
    /**
     * Begin transaction
     * 
     * @return bool Success or failure
     */
    public function beginTransaction() {
        return $this->conn->beginTransaction();
    }
    
    /**
     * Commit transaction
     * 
     * @return bool Success or failure
     */
    public function commit() {
        return $this->conn->commit();
    }
    
    /**
     * Rollback transaction
     * 
     * @return bool Success or failure
     */
    public function rollback() {
        return $this->conn->rollback();
    }
    
    /**
     * Close database connection
     */
    public function close() {
        $this->conn = null;
    }
    
    /**
     * Destructor - clean up resources
     */
    public function __destruct() {
        $this->close();
    }
}
