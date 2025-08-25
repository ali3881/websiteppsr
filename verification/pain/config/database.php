<?php
/**
 * Database configuration
 */

// PostgreSQL database credentials - from environment variables
define('DB_HOST', getenv('PGHOST'));
define('DB_PORT', getenv('PGPORT'));
define('DB_NAME', getenv('PGDATABASE'));
define('DB_USER', getenv('PGUSER'));
define('DB_PASS', getenv('PGPASSWORD'));
define('DB_URL', getenv('DATABASE_URL'));
