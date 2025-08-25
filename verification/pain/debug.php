<?php
/**
 * Debug page to check if PHP is working properly
 */

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Output basic HTML
echo "<!DOCTYPE html>
<html>
<head>
    <title>PPSR Debug Page</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>PPSR Debug Page</h1>
    <p>PHP Version: <span class='success'>" . phpversion() . "</span></p>";

// Check database connection
try {
    echo "<h2>Database Connection Test</h2>";
    echo "<p>Trying to connect to PostgreSQL...</p>";
    
    $host = getenv('PGHOST');
    $port = getenv('PGPORT');
    $dbname = getenv('PGDATABASE');
    $user = getenv('PGUSER');
    $password = getenv('PGPASSWORD');
    
    echo "<p>Host: $host</p>";
    echo "<p>Port: $port</p>";
    echo "<p>Database: $dbname</p>";
    echo "<p>User: $user</p>";
    
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password";
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p class='success'>Database connection successful!</p>";
    
    // Test a simple query
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetchColumn();
    echo "<p>PostgreSQL Version: <span class='success'>$version</span></p>";
    
} catch (PDOException $e) {
    echo "<p class='error'>Database connection failed: " . $e->getMessage() . "</p>";
}

// Check required extensions
echo "<h2>PHP Extensions</h2>";
$requiredExtensions = ['pdo', 'pdo_pgsql', 'json', 'curl', 'openssl'];
foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p>$ext: <span class='success'>Loaded</span></p>";
    } else {
        echo "<p>$ext: <span class='error'>Not loaded</span></p>";
    }
}

// Check file permissions
echo "<h2>File System Checks</h2>";
$directories = ['.', 'api', 'assets', 'auth', 'classes', 'config', 'db', 'includes', 'pages'];
foreach ($directories as $dir) {
    if (file_exists($dir)) {
        echo "<p>$dir: <span class='success'>Exists</span> (Permissions: " . substr(sprintf('%o', fileperms($dir)), -4) . ")</p>";
    } else {
        echo "<p>$dir: <span class='error'>Not found</span></p>";
    }
}

// Environment variables
echo "<h2>Environment Variables</h2>";
echo "<pre>";
print_r($_ENV);
echo "</pre>";

echo "</body></html>";
?>