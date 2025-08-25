<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>PHP Diagnostic Information</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";

echo "<h2>cURL Information</h2>";
if (function_exists('curl_version')) {
    $curlInfo = curl_version();
    echo "<p>cURL Version: " . $curlInfo['version'] . "</p>";
    echo "<p>SSL Version: " . $curlInfo['ssl_version'] . "</p>";
    echo "<p>Protocols: " . implode(', ', $curlInfo['protocols']) . "</p>";
} else {
    echo "<p>cURL is not available</p>";
}

echo "<h2>Loaded Extensions</h2>";
echo "<p>" . implode(', ', get_loaded_extensions()) . "</p>";

echo "<h2>Database Extensions</h2>";
if (extension_loaded('mysqli')) {
    echo "<p>MySQLi is available</p>";
} else {
    echo "<p>MySQLi is not available</p>";
}

if (extension_loaded('pdo_mysql')) {
    echo "<p>PDO MySQL is available</p>";
} else {
    echo "<p>PDO MySQL is not available</p>";
}

echo "<h2>JSON Support</h2>";
if (function_exists('json_encode') && function_exists('json_decode')) {
    echo "<p>JSON functions are available</p>";
} else {
    echo "<p>JSON functions are not available</p>";
}

echo "<h2>Server Variables</h2>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p>Script Filename: " . $_SERVER['SCRIPT_FILENAME'] . "</p>";
echo "<p>PHP_SELF: " . $_SERVER['PHP_SELF'] . "</p>";

echo "<h2>File Permissions</h2>";
echo "<p>Current file permissions: " . substr(sprintf('%o', fileperms(__FILE__)), -4) . "</p>";
echo "<p>Current file owner: " . fileowner(__FILE__) . "</p>";
echo "<p>Current file group: " . filegroup(__FILE__) . "</p>";

echo "<h2>Directory Write Access</h2>";
$testDir = dirname(__FILE__);
if (is_writable($testDir)) {
    echo "<p>Directory is writable: " . $testDir . "</p>";
} else {
    echo "<p>Directory is not writable: " . $testDir . "</p>";
}

echo "<h2>Include Path</h2>";
echo "<p>" . get_include_path() . "</p>";

echo "<h2>Common Configuration Issues</h2>";
$issues = [];

if (ini_get('display_errors') != '1') {
    $issues[] = "display_errors is disabled";
}

if (ini_get('allow_url_fopen') != '1') {
    $issues[] = "allow_url_fopen is disabled";
}

if (ini_get('file_uploads') != '1') {
    $issues[] = "file_uploads is disabled";
}

$memoryLimit = ini_get('memory_limit');
if (intval($memoryLimit) < 64) {
    $issues[] = "memory_limit may be too low: " . $memoryLimit;
}

$maxExecutionTime = ini_get('max_execution_time');
if (intval($maxExecutionTime) < 30) {
    $issues[] = "max_execution_time may be too low: " . $maxExecutionTime;
}

if (empty($issues)) {
    echo "<p>No common configuration issues detected</p>";
} else {
    echo "<ul>";
    foreach ($issues as $issue) {
        echo "<li>" . $issue . "</li>";
    }
    echo "</ul>";
}

echo "<h2>Full PHP Info</h2>";
phpinfo();
?>
