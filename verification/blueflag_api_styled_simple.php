<?php
/**
 * BlueFlag API – Enhanced sandbox test script with improved GUI
 *
 * Drop this file on your server (e.g. https://ppsrsecuritycheck.com.au/blueflag_api_styled.php)
 * and visit it with an optional `vin` query‑string, e.g.
 *   blueflag_api_styled.php?vin=KMHH351EMKU00TEST
 *
 * It calls the VIN decoder endpoint using direct API key authentication
 * as documented by BlueFlag.
 */

/* ------------------------------------------------------------------------
   Configuration
   -------------------------------------------------------------------- */
$apiKey  = 'secret_SANDBOX_ReWePO37E71NISMvrnFX31tuWQdCZAJG9omwV815_o-Q8AAh6UG6'; // TODO: replace with your LIVE key in production
$baseUrl = 'https://sandbox.blueflag.com.au';                                       // Use https://api.blueflag.com.au for live

/* ------------------------------------------------------------------------
   Build request
   -------------------------------------------------------------------- */
$vin = isset($_GET['vin']) ? trim($_GET['vin']) : 'KMHH351EMKU00TEST';
$endpoint = '/vin_decoder?vin=' . urlencode($vin);
$url = $baseUrl . $endpoint;

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_HTTPHEADER     => [
        'Authorization: ' . $apiKey,
        'Accept: application/json'
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT        => 30,
]);

$responseBody = curl_exec($ch);
$httpCode     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError    = curl_error($ch);
curl_close($ch);

/* ------------------------------------------------------------------------
   Prepare response data
   -------------------------------------------------------------------- */
$responseData = [
    'request' => [
        'url'         => $url,
        'method'      => 'GET',
        'headers'     => ['Authorization: **redacted**', 'Accept: application/json'],
    ],
    'response' => [
        'http_code'   => $httpCode,
        'body_json'   => json_decode($responseBody, true),
        'raw_body'    => $responseBody,
        'curl_error'  => $curlError,
    ],
];

$vehicleData = [];
if ($httpCode == 200 && !empty($responseBody)) {
    $decodedResponse = json_decode($responseBody, true);
    if (isset($decodedResponse['vehicle'])) {
        $vehicleData = $decodedResponse['vehicle'];
    } elseif (isset($decodedResponse['data']) && isset($decodedResponse['data']['vehicle'])) {
        $vehicleData = $decodedResponse['data']['vehicle'];
    }
}

$isSuccess = ($httpCode == 200 && empty($curlError));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlueFlag API - VIN Decoder</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --gray-color: #95a5a6;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f7fa;
            padding: 0;
            margin: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            background: var(--primary-color);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
        }

        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-right: 10px;
            color: var(--secondary-color);
        }

        .header-right {
            display: flex;
            align-items: center;
        }

        .api-status {
            display: flex;
            align-items: center;
            margin-right: 20px;
            font-size: 14px;
        }

        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .status-active {
            background-color: var(--success-color);
        }

        .status-inactive {
            background-color: var(--danger-color);
        }

        .card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .card-header {
            background: var(--primary-color);
            color: white;
            padding: 15px 20px;
            font-weight: 500;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h2 {
            font-size: 18px;
            margin: 0;
        }

        .card-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 16px;
            transition: var(--transition);
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            text-align: center;
            transition: var(--transition);
            text-decoration: none;
        }

        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        .btn-primary {
            background: var(--secondary-color);
        }

        .btn-success {
            background: var(--success-color);
        }

        .btn-danger {
            background: var(--danger-color);
        }

        .btn-warning {
            background: var(--warning-color);
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: var(--border-radius);
            border-left: 4px solid transparent;
        }

        .alert-danger {
            background-color: #fdf7f7;
            border-left-color: var(--danger-color);
            color: #a94442;
        }

        .alert-warning {
            background-color: #fcf8f2;
            border-left-color: var(--warning-color);
            color: #8a6d3b;
        }

        .alert-success {
            background-color: #f4fcf6;
            border-left-color: var(--success-color);
            color: #3c763d;
        }

        .alert-info {
            background-color: #f4f8fa;
            border-left-color: var(--secondary-color);
            color: #31708f;
        }

        .vehicle-info {
            background: #f9f9f9;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: var(--border-radius);
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .vehicle-info-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .vehicle-info-header h3 {
            margin: 0;
            color: var(--primary-color);
            font-size: 20px;
        }

        .vehicle-info-body {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }

        .vehicle-info-item {
            margin-bottom: 10px;
        }

        .vehicle-info-item strong {
            display: block;
            font-size: 14px;
            color: var(--gray-color);
            margin-bottom: 5px;
        }

        .vehicle-info-item span {
            font-size: 16px;
            color: var(--dark-color);
        }

        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: var(--transition);
            font-weight: 500;
        }

        .tab.active {
            border-bottom-color: var(--secondary-color);
            color: var(--secondary-color);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status-badge-success {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .status-badge-warning {
            background-color: #fff8e1;
            color: #f57f17;
        }

        .status-badge-danger {
            background-color: #ffebee;
            color: #c62828;
        }

        .status-badge-info {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .json-viewer {
            background-color: #f8f9fa;
            border: 1px solid #eee;
            border-radius: var(--border-radius);
            padding: 15px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.5;
            overflow-x: auto;
            white-space: pre-wrap;
        }

        .footer {
            margin-top: 50px;
            padding: 30px 0;
            background: var(--primary-color);
            color: white;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-left {
            font-size: 14px;
        }

        .footer-right {
            font-size: 14px;
            text-align: right;
        }

        @media (max-width: 768px) {
            .vehicle-info-body {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                flex-direction: column;
                text-align: center;
            }
            
            .footer-right {
                margin-top: 15px;
                text-align: center;
            }
            
            header .container {
                flex-direction: column;
            }
            
            .header-right {
                margin-top: 15px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <i class="fas fa-car"></i> BlueFlag API VIN Decoder
            </div>
            <div class="header-right">
                <div class="api-status">
                    <?php if ($isSuccess): ?>
                        <div class="status-indicator status-active"></div> API Connected
                    <?php else: ?>
                        <div class="status-indicator status-inactive"></div> API Issue
                    <?php endif; ?>
                </div>
                <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="btn">New Search</a>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Search Form -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-search"></i> VIN Search</h2>
            </div>
            <div class="card-body">
                <form method="get" action="">
                    <div class="form-group">
                        <label for="vin">Enter Vehicle Identification Number (VIN):</label>
                        <input type="text" id="vin" name="vin" value="<?php echo htmlspecialchars($vin); ?>" required placeholder="Enter 17-character VIN (e.g., KMHH351EMKU00TEST)">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>
                
                <div class="alert alert-info" style="margin-top: 20px;">
                    <i class="fas fa-info-circle"></i> Enter a 17-character VIN to retrieve vehicle information from the BlueFlag API.
                </div>
            </div>
        </div>

        <!-- Results Section -->
        <?php if (!empty($responseBody)): ?>
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-file-alt"></i> Search Results</h2>
                    <span class="status-badge <?php echo $isSuccess ? 'status-badge-success' : 'status-badge-danger'; ?>">
                        Status: <?php echo $httpCode; ?>
                    </span>
                </div>
                <div class="card-body">
                    <?php if (!$isSuccess): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <strong>Error:</strong> We encountered an issue while retrieving vehicle information.
                            <?php if (!empty($curlError)): ?>
                                <p>cURL Error: <?php echo htmlspecialchars($curlError); ?></p>
                            <?php endif; ?>
                            <p>HTTP Status Code: <?php echo $httpCode; ?></p>
                        </div>
                    <?php elseif (!empty($vehicleData)): ?>
                        <div class="vehicle-info">
                            <div class="vehicle-info-header">
                                <h3>
                                    <?php 
                                        $make = $vehicleData['make'] ?? '';
                                        $model = $vehicleData['model'] ?? '';
                                        $year = $vehicleData['year'] ?? '';
                                        echo !empty($make) && !empty($model) ? "$year $make $model" : "Vehicle Summary";
                                    ?>
                                </h3>
                                <?php if (isset($vehicleData['vin'])): ?>
                                    <span class="status-badge status-badge-info">
                                        VIN: <?php echo htmlspecialchars($vehicleData['vin']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="vehicle-info-body">
                                <?php foreach ($vehicleData as $key => $value): ?>
                                    <?php if (!is_array($value) && !is_object($value)): ?>
                                        <div class="vehicle-info-item">
                                            <strong><?php echo ucwords(str_replace('_', ' ', $key)); ?></strong>
                                            <span><?php echo htmlspecialchars($value); ?></span>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> The API returned a successful response, but no vehicle data was found.
                        </div>
                    <?php endif; ?>

                    <div class="tabs">
                        <div class="tab active" data-tab="formatted">Formatted Response</div>
                        <div class="tab" data-tab="raw">Raw Response</div>
                    </div>
                    
                    <div id="formatted" class="tab-content active">
                        <div class="json-viewer">
                            <?php echo json_encode($responseData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
                        </div>
                    </div>
                    
                    <div id="raw" class="tab-content">
                        <div class="json-viewer">
                            <?php echo htmlspecialchars($responseBody); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-left">
                    <p>BlueFlag API VIN Decoder Test Tool</p>
                </div>
                <div class="footer-right">
                    <p>API Environment: <?php echo strpos($baseUrl, 'sandbox') !== false ? 'Sandbox' : 'Production'; ?></p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));
                    
                    tab.classList.add('active');
                    const tabId = tab.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });
        });
    </script>
</body>
</html>
