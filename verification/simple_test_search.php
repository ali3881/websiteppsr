<?php
/**
 * Simple Test Search Page for PPSR Security Check
 * 
 * This standalone file provides a simple test search form that bypasses
 * the payment step and goes directly to results. It includes all necessary
 * code in a single file for easy deployment.
 * 
 * Upload this file to your website's root directory and access it at:
 * https://ppsrsecuritycheck.com.au/simple_test_search.php
 */

$dbHost = 'localhost';
$dbUser = 'ppsrsecuritychec_user';
$dbPass = 'ppsrsecuritychec_ppsr_db';
$dbName = 'ppsrsecuritychec_ppsr_db';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
}

define('BLUEFLAG_API_SANDBOX_URL', 'https://sandbox.blueflag.com.au');
define('BLUEFLAG_API_SANDBOX_KEY', 'secret_SANDBOX_ReWePO37E71NISMvrnFX31tuWQdCZAJG9omwV815_o-Q8AAh6UG6');
define('USE_MOCK_DATA', true); // Set to false to use real API calls

$searchResults = null;
$errorMessage = '';
$searchType = '';
$searchValue = '';
$state = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searchValue = isset($_POST['search_value']) ? trim($_POST['search_value']) : '';
    $state = isset($_POST['state']) ? trim($_POST['state']) : '';
    
    if (empty($searchValue)) {
        $errorMessage = 'Please enter a VIN or registration plate.';
    } else {
        if (strlen($searchValue) == 17) {
            $searchType = 'vin';
        } else {
            $searchType = 'registration';
            if (empty($state)) {
                $errorMessage = 'Please select a state for the registration plate.';
            }
        }
        
        if (empty($errorMessage)) {
            if (USE_MOCK_DATA) {
                $searchResults = getMockData($searchType, $searchValue, $state);
            } else {
                $searchResults = performBlueFlagSearch($searchType, $searchValue, $state);
            }
        }
    }
}

/**
 * Perform a search using the BlueFlag API
 * 
 * @param string $searchType The type of search (vin or registration)
 * @param string $searchValue The search value (VIN or registration plate)
 * @param string $state The state (for registration plate searches)
 * @return array The search results
 */
function performBlueFlagSearch($searchType, $searchValue, $state) {
    $apiKey = BLUEFLAG_API_SANDBOX_KEY;
    $apiUrl = BLUEFLAG_API_SANDBOX_URL;
    
    if ($searchType === 'vin') {
        $endpoint = '/api/v1/ppsr/search/vin';
        $data = [
            'vin' => $searchValue
        ];
    } else {
        $endpoint = '/api/v1/ppsr/search/registration';
        $data = [
            'registration' => $searchValue,
            'state' => $state
        ];
    }
    
    $ch = curl_init($apiUrl . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ]);
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    curl_close($ch);
    
    if ($error) {
        error_log("BlueFlag API Error: " . $error);
        return [
            'success' => false,
            'error' => 'Error communicating with BlueFlag API: ' . $error
        ];
    }
    
    $result = json_decode($response, true);
    
    if ($statusCode != 200) {
        error_log("BlueFlag API Error: " . print_r($result, true));
        return [
            'success' => false,
            'error' => isset($result['error']) ? $result['error'] : 'Unknown error'
        ];
    }
    
    return [
        'success' => true,
        'data' => $result
    ];
}

/**
 * Get mock data for testing
 * 
 * @param string $searchType The type of search (vin or registration)
 * @param string $searchValue The search value (VIN or registration plate)
 * @param string $state The state (for registration plates)
 * @return array The mock search results
 */
function getMockData($searchType, $searchValue, $state) {
    $currentDate = date('Y-m-d');
    
    if ($searchType === 'vin') {
        $vehicleData = [
            'vin' => $searchValue,
            'make' => 'BMW',
            'model' => '3 Series',
            'year' => '2019',
            'body_type' => 'Sedan',
            'engine_number' => 'B47D20A' . substr(md5($searchValue), 0, 6),
            'color' => 'White',
            'transmission' => 'Automatic',
            'fuel_type' => 'Diesel'
        ];
    } else {
        $vehicleData = [
            'registration' => $searchValue,
            'state' => $state,
            'make' => 'Toyota',
            'model' => 'Corolla',
            'year' => '2020',
            'body_type' => 'Hatchback',
            'engine_number' => '2ZR' . substr(md5($searchValue), 0, 8),
            'color' => 'Silver',
            'transmission' => 'Automatic',
            'fuel_type' => 'Petrol'
        ];
    }
    
    $securityInterests = [
        [
            'registration_number' => '202105' . rand(100000, 999999),
            'registration_date' => date('Y-m-d', strtotime('-' . rand(1, 365) . ' days')),
            'expiry_date' => date('Y-m-d', strtotime('+' . rand(365, 730) . ' days')),
            'secured_party' => 'SAMPLE BANK LIMITED',
            'collateral_class' => 'Motor Vehicle',
            'status' => 'Current'
        ]
    ];
    
    if (rand(0, 1) == 1) {
        $securityInterests[] = [
            'registration_number' => '202004' . rand(100000, 999999),
            'registration_date' => date('Y-m-d', strtotime('-' . rand(366, 730) . ' days')),
            'expiry_date' => date('Y-m-d', strtotime('+' . rand(1, 364) . ' days')),
            'secured_party' => 'FINANCE COMPANY PTY LTD',
            'collateral_class' => 'Motor Vehicle',
            'status' => 'Current'
        ];
    }
    
    $stolen = (rand(0, 10) == 0); // 10% chance of being stolen
    $writtenOff = (rand(0, 5) == 0); // 20% chance of being written off
    
    return [
        'success' => true,
        'data' => [
            'vehicle' => $vehicleData,
            'ppsr' => [
                'search_date' => $currentDate,
                'search_certificate_number' => 'TEST' . rand(10000000, 99999999),
                'security_interests' => $securityInterests,
                'stolen' => $stolen,
                'written_off' => $writtenOff,
                'written_off_details' => $writtenOff ? [
                    'date' => date('Y-m-d', strtotime('-' . rand(1, 365) . ' days')),
                    'type' => (rand(0, 1) == 0) ? 'Statutory' : 'Repairable',
                    'jurisdiction' => $state ?: 'NSW'
                ] : null
            ]
        ]
    ];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPSR Security Check - Test Search</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #007bff;
            margin-bottom: 10px;
        }
        .search-form {
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .state-dropdown {
            display: none;
        }
        .results-container {
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .vehicle-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .security-interests {
            margin-top: 20px;
        }
        .security-interest {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .alert-stolen {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-written-off {
            background-color: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .certificate-info {
            background-color: #e2f0ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0069d9;
            border-color: #0062cc;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>PPSR Security Check</h1>
            <p>Test Search Page - Bypasses Payment</p>
        </div>
        
        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        
        <?php if ($searchResults === null): ?>
            <!-- Search Form -->
            <div class="search-form">
                <form method="post" action="">
                    <div class="form-group">
                        <label for="search_value">Enter VIN or Registration Plate:</label>
                        <input type="text" class="form-control" id="search_value" name="search_value" placeholder="e.g., WBAPG76G49NXXXXXX or ABC123" required>
                        <small class="form-text text-muted">For VIN, enter all 17 characters. For registration plates, enter the plate number.</small>
                    </div>
                    
                    <div class="form-group state-dropdown" id="state_group">
                        <label for="state">Select State:</label>
                        <select class="form-control" id="state" name="state">
                            <option value="">Select State</option>
                            <option value="ACT">Australian Capital Territory</option>
                            <option value="NSW">New South Wales</option>
                            <option value="NT">Northern Territory</option>
                            <option value="QLD">Queensland</option>
                            <option value="SA">South Australia</option>
                            <option value="TAS">Tasmania</option>
                            <option value="VIC">Victoria</option>
                            <option value="WA">Western Australia</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
        <?php else: ?>
            <!-- Search Results -->
            <div class="results-container">
                <h2>Search Results</h2>
                
                <?php if (!$searchResults['success']): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($searchResults['error']); ?>
                    </div>
                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="btn btn-primary">Back to Search</a>
                <?php else: ?>
                    <?php $data = $searchResults['data']; ?>
                    
                    <div class="certificate-info">
                        <h4>PPSR Certificate Information</h4>
                        <p><strong>Search Date:</strong> <?php echo htmlspecialchars($data['ppsr']['search_date']); ?></p>
                        <p><strong>Certificate Number:</strong> <?php echo htmlspecialchars($data['ppsr']['search_certificate_number']); ?></p>
                    </div>
                    
                    <div class="vehicle-info">
                        <h4>Vehicle Information</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <?php if (isset($data['vehicle']['vin'])): ?>
                                    <p><strong>VIN:</strong> <?php echo htmlspecialchars($data['vehicle']['vin']); ?></p>
                                <?php endif; ?>
                                
                                <?php if (isset($data['vehicle']['registration'])): ?>
                                    <p><strong>Registration:</strong> <?php echo htmlspecialchars($data['vehicle']['registration']); ?></p>
                                    <p><strong>State:</strong> <?php echo htmlspecialchars($data['vehicle']['state']); ?></p>
                                <?php endif; ?>
                                
                                <p><strong>Make:</strong> <?php echo htmlspecialchars($data['vehicle']['make']); ?></p>
                                <p><strong>Model:</strong> <?php echo htmlspecialchars($data['vehicle']['model']); ?></p>
                                <p><strong>Year:</strong> <?php echo htmlspecialchars($data['vehicle']['year']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Body Type:</strong> <?php echo htmlspecialchars($data['vehicle']['body_type']); ?></p>
                                <p><strong>Engine Number:</strong> <?php echo htmlspecialchars($data['vehicle']['engine_number']); ?></p>
                                <p><strong>Color:</strong> <?php echo htmlspecialchars($data['vehicle']['color']); ?></p>
                                <p><strong>Transmission:</strong> <?php echo htmlspecialchars($data['vehicle']['transmission']); ?></p>
                                <p><strong>Fuel Type:</strong> <?php echo htmlspecialchars($data['vehicle']['fuel_type']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($data['ppsr']['stolen']): ?>
                        <div class="alert-stolen">
                            <h4>⚠️ This vehicle has been reported as stolen</h4>
                            <p>This vehicle appears on a stolen vehicle register. You should not proceed with any purchase until this matter is resolved.</p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($data['ppsr']['written_off']): ?>
                        <div class="alert-written-off">
                            <h4>⚠️ This vehicle has been written off</h4>
                            <p><strong>Date:</strong> <?php echo htmlspecialchars($data['ppsr']['written_off_details']['date']); ?></p>
                            <p><strong>Type:</strong> <?php echo htmlspecialchars($data['ppsr']['written_off_details']['type']); ?></p>
                            <p><strong>Jurisdiction:</strong> <?php echo htmlspecialchars($data['ppsr']['written_off_details']['jurisdiction']); ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="security-interests">
                        <h4>Security Interests</h4>
                        <?php if (empty($data['ppsr']['security_interests'])): ?>
                            <p>No security interests found for this vehicle.</p>
                        <?php else: ?>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Registration Number</th>
                                        <th>Registration Date</th>
                                        <th>Expiry Date</th>
                                        <th>Secured Party</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data['ppsr']['security_interests'] as $interest): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($interest['registration_number']); ?></td>
                                            <td><?php echo htmlspecialchars($interest['registration_date']); ?></td>
                                            <td><?php echo htmlspecialchars($interest['expiry_date']); ?></td>
                                            <td><?php echo htmlspecialchars($interest['secured_party']); ?></td>
                                            <td><?php echo htmlspecialchars($interest['status']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-4">
                        <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="btn btn-primary">New Search</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#search_value').on('input', function() {
                var value = $(this).val().trim();
                if (value.length == 17) {
                    $('#state_group').hide();
                } else if (value.length > 0) {
                    $('#state_group').show();
                } else {
                    $('#state_group').hide();
                }
            });
            
            $('#search_value').trigger('input');
        });
    </script>
</body>
</html>
