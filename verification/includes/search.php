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
$dbUser = 'ppsrsecuritychec_ppsr_db';
$dbPass = 'h2(Iu}p?8O)X4he+';
$dbName = 'ppsrsecuritychec_ppsr_db';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
}

if (!defined('INFOAGENT_API_URL')) define('INFOAGENT_API_URL', 'https://api.infoagent.com.au');
if (!defined('INFOAGENT_OAUTH_ENDPOINT')) define('INFOAGENT_OAUTH_ENDPOINT', '/auth/v1/token/oauth');
if (!defined('INFOAGENT_PPSR_REPORT_ENDPOINT')) define('INFOAGENT_PPSR_REPORT_ENDPOINT', '/ivds/v1/au/vehicle-report/ppsr');
if (!defined('INFOAGENT_PPSR_CERTIFICATE_ENDPOINT')) define('INFOAGENT_PPSR_CERTIFICATE_ENDPOINT', '/ivds/v1/au/vehicle-report/ppsr/{transactionId}/certificate');
if (!defined('INFOAGENT_CLIENT_ID')) define('INFOAGENT_CLIENT_ID', 'QaTLBHp2wOdfxOvZugl4');
if (!defined('INFOAGENT_CLIENT_SECRET')) define('INFOAGENT_CLIENT_SECRET', 'f63280a4-ca30-4dfb-87c8-3bcbbdb87cc7');
if (!defined('INFOAGENT_TOKEN_CACHE_FILE')) define('INFOAGENT_TOKEN_CACHE_FILE', __DIR__ . '/../cache/infoagent_token.json');

require_once 'includes/api_client.php';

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
            if ($searchType === 'vin') {
                $searchResults = performVinSearch($searchValue, isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null, $state);
            } else {
                $searchResults = performRegistrationSearch($searchValue, $state, isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null);
            }
            
            if ($searchResults && isset($searchResults['success']) && $searchResults['success']) {
                $formattedResults = formatSearchResults($searchResults, $searchValue);
                $searchResults = $formattedResults;
            } else {
                $errorMessage = isset($searchResults['error']) ? $searchResults['error'] : 'Search failed. Please try again.';
                $searchResults = null;
            }
        }
    }
}

/**
 * Formats the search results for display in HTML
 * 
 * @param array $searchResults The search results from performVinSearch or performRegistrationSearch
 * @param string $searchValue The VIN or registration plate
 * @return array The formatted search results
 */
function formatSearchResults($searchResults, $searchValue) {
    if (!isset($searchResults['success']) || !$searchResults['success']) {
        return [
            'success' => false,
            'error' => isset($searchResults['error']) ? $searchResults['error'] : 'Unknown error'
        ];
    }
    
    $formattedData = [
        'success' => true,
        'data' => [
            'vehicle' => [
                'vin' => $searchValue,
                'make' => 'N/A',
                'model' => 'N/A',
                'year' => 'N/A',
                'body_type' => 'N/A',
                'engine_number' => 'N/A',
                'color' => 'N/A',
                'transmission' => 'N/A',
                'fuel_type' => 'N/A'
            ],
            'ppsr' => [
                'search_date' => date('Y-m-d'),
                'search_certificate_number' => 'N/A',
                'security_interests' => [],
                'stolen' => false,
                'written_off' => false,
                'written_off_details' => null
            ]
        ]
    ];
    
    error_log("InfoAgent API Response: " . (isset($searchResults['raw_response']) ? $searchResults['raw_response'] : 'No raw response'));
    
    $apiData = null;
    if (isset($searchResults['data']) && is_array($searchResults['data'])) {
        $apiData = $searchResults['data'];
    } 
    else if (isset($searchResults['raw_response'])) {
        $apiData = json_decode($searchResults['raw_response'], true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON decode error: " . json_last_error_msg());
            $apiData = null;
        }
    }
    
    if ($apiData && is_array($apiData)) {
        if (isset($apiData['id'])) {
            $formattedData['data']['ppsr']['search_certificate_number'] = $apiData['id'];
            $formattedData['data']['transactionId'] = $apiData['id'];
        } elseif (isset($apiData['transactionId'])) {
            $formattedData['data']['ppsr']['search_certificate_number'] = $apiData['transactionId'];
            $formattedData['data']['transactionId'] = $apiData['transactionId'];
        }
        
        if (isset($apiData['result']) && is_array($apiData['result'])) {
            if (isset($apiData['result']['vehicle']) && is_array($apiData['result']['vehicle'])) {
                if (isset($apiData['result']['vehicle']['identification']) && is_array($apiData['result']['vehicle']['identification'])) {
                    if (isset($apiData['result']['vehicle']['identification']['vin'])) {
                        $formattedData['data']['vehicle']['vin'] = $apiData['result']['vehicle']['identification']['vin'];
                    }
                    if (isset($apiData['result']['vehicle']['identification']['plate'])) {
                        $formattedData['data']['vehicle']['registration'] = $apiData['result']['vehicle']['identification']['plate'];
                    }
                    if (isset($apiData['result']['vehicle']['identification']['state'])) {
                        $formattedData['data']['vehicle']['state'] = $apiData['result']['vehicle']['identification']['state'];
                    }
                    if (isset($apiData['result']['vehicle']['identification']['chassis'])) {
                        $formattedData['data']['vehicle']['chassis'] = $apiData['result']['vehicle']['identification']['chassis'];
                    }
                }
                
                if (isset($apiData['result']['vehicle']['details']) && is_array($apiData['result']['vehicle']['details'])) {
                    if (isset($apiData['result']['vehicle']['details']['make'])) {
                        $formattedData['data']['vehicle']['make'] = $apiData['result']['vehicle']['details']['make'];
                    }
                    if (isset($apiData['result']['vehicle']['details']['model'])) {
                        $formattedData['data']['vehicle']['model'] = $apiData['result']['vehicle']['details']['model'];
                    }
                    if (isset($apiData['result']['vehicle']['details']['year'])) {
                        $formattedData['data']['vehicle']['year'] = $apiData['result']['vehicle']['details']['year'];
                    }
                    if (isset($apiData['result']['vehicle']['details']['bodyType'])) {
                        $formattedData['data']['vehicle']['body_type'] = $apiData['result']['vehicle']['details']['bodyType'];
                    }
                    if (isset($apiData['result']['vehicle']['details']['engineNumber'])) {
                        $formattedData['data']['vehicle']['engine_number'] = $apiData['result']['vehicle']['details']['engineNumber'];
                    }
                    if (isset($apiData['result']['vehicle']['details']['colour'])) {
                        $formattedData['data']['vehicle']['color'] = $apiData['result']['vehicle']['details']['colour'];
                    } elseif (isset($apiData['result']['vehicle']['details']['color'])) {
                        $formattedData['data']['vehicle']['color'] = $apiData['result']['vehicle']['details']['color'];
                    }
                    if (isset($apiData['result']['vehicle']['details']['fuelType'])) {
                        $formattedData['data']['vehicle']['fuel_type'] = $apiData['result']['vehicle']['details']['fuelType'];
                    } elseif (isset($apiData['result']['vehicle']['details']['fuel'])) {
                        $formattedData['data']['vehicle']['fuel_type'] = $apiData['result']['vehicle']['details']['fuel'];
                    } elseif (isset($apiData['result']['vehicle']['details']['fuel_type'])) {
                        $formattedData['data']['vehicle']['fuel_type'] = $apiData['result']['vehicle']['details']['fuel_type'];
                    }
                    
                    if (isset($apiData['result']['vehicle']['details']['transmission'])) {
                        $formattedData['data']['vehicle']['transmission'] = $apiData['result']['vehicle']['details']['transmission'];
                    } elseif (isset($apiData['result']['vehicle']['details']['gearbox'])) {
                        $formattedData['data']['vehicle']['transmission'] = $apiData['result']['vehicle']['details']['gearbox'];
                    } elseif (isset($apiData['result']['vehicle']['details']['transmissionType'])) {
                        $formattedData['data']['vehicle']['transmission'] = $apiData['result']['vehicle']['details']['transmissionType'];
                    }
                    
                    if (isset($apiData['result']['vehicle']['details'])) {
                        error_log("Vehicle details from API: " . json_encode($apiData['result']['vehicle']['details']));
                    }
                    if (isset($apiData['result']['vehicle']['details']['vehicleType'])) {
                        $formattedData['data']['vehicle']['vehicle_type'] = $apiData['result']['vehicle']['details']['vehicleType'];
                    }
                }
                
                if (isset($apiData['result']['vehicle']['writtenOffIncidents']) && !empty($apiData['result']['vehicle']['writtenOffIncidents'])) {
                    $formattedData['data']['ppsr']['written_off'] = true;
                    $formattedData['data']['ppsr']['written_off_details'] = [
                        'date' => date('Y-m-d'),
                        'type' => 'Unknown',
                        'jurisdiction' => 'Unknown'
                    ];
                    
                    $incident = $apiData['result']['vehicle']['writtenOffIncidents'][0];
                    if (is_string($incident) && preg_match('/([^,]+), ([^,]+), ([^,]+), (.+)/', $incident, $matches)) {
                        $formattedData['data']['ppsr']['written_off_details']['date'] = $matches[3];
                        $formattedData['data']['ppsr']['written_off_details']['type'] = $matches[4];
                        $formattedData['data']['ppsr']['written_off_details']['jurisdiction'] = $matches[2];
                    }
                }
                
                if (isset($apiData['result']['vehicle']['stolenIncidents']) && !empty($apiData['result']['vehicle']['stolenIncidents'])) {
                    $formattedData['data']['ppsr']['stolen'] = true;
                }
                
                if (isset($apiData['result']['vehicle']['ppsrSearchResult']) && 
                    isset($apiData['result']['vehicle']['ppsrSearchResult']['securityInterests']) && 
                    is_array($apiData['result']['vehicle']['ppsrSearchResult']['securityInterests'])) {
                    
                    foreach ($apiData['result']['vehicle']['ppsrSearchResult']['securityInterests'] as $interest) {
                        $formattedData['data']['ppsr']['security_interests'][] = [
                            'registration_number' => isset($interest['registrationNumber']) ? $interest['registrationNumber'] : 'N/A',
                            'registration_date' => isset($interest['startDate']) ? $interest['startDate'] : 'N/A',
                            'expiry_date' => isset($interest['endDate']) ? $interest['endDate'] : 'N/A',
                            'secured_party' => isset($interest['securedParties'][0]['organisation']['name']) ? 
                                $interest['securedParties'][0]['organisation']['name'] : 'N/A',
                            'collateral_class' => 'Motor Vehicle',
                            'status' => 'Current'
                        ];
                    }
                }
            }
        }
        
        if (isset($apiData['make'])) {
            $formattedData['data']['vehicle']['make'] = $apiData['make'];
        }
        if (isset($apiData['model'])) {
            $formattedData['data']['vehicle']['model'] = $apiData['model'];
        }
        if (isset($apiData['year'])) {
            $formattedData['data']['vehicle']['year'] = $apiData['year'];
        }
        if (isset($apiData['bodyType'])) {
            $formattedData['data']['vehicle']['body_type'] = $apiData['bodyType'];
        }
        if (isset($apiData['engineNumber'])) {
            $formattedData['data']['vehicle']['engine_number'] = $apiData['engineNumber'];
        }
        if (isset($apiData['color'])) {
            $formattedData['data']['vehicle']['color'] = $apiData['color'];
        } elseif (isset($apiData['colour'])) {
            $formattedData['data']['vehicle']['color'] = $apiData['colour'];
        }
        if (isset($apiData['transmission'])) {
            $formattedData['data']['vehicle']['transmission'] = $apiData['transmission'];
        } elseif (isset($apiData['gearbox'])) {
            $formattedData['data']['vehicle']['transmission'] = $apiData['gearbox'];
        } elseif (isset($apiData['transmissionType'])) {
            $formattedData['data']['vehicle']['transmission'] = $apiData['transmissionType'];
        }
        
        if (isset($apiData['fuelType'])) {
            $formattedData['data']['vehicle']['fuel_type'] = $apiData['fuelType'];
        } elseif (isset($apiData['fuel'])) {
            $formattedData['data']['vehicle']['fuel_type'] = $apiData['fuel'];
        } elseif (isset($apiData['fuel_type'])) {
            $formattedData['data']['vehicle']['fuel_type'] = $apiData['fuel_type'];
        }
        
        if (isset($apiData['vehicle']) && is_array($apiData['vehicle'])) {
            if (isset($apiData['vehicle']['make'])) {
                $formattedData['data']['vehicle']['make'] = $apiData['vehicle']['make'];
            }
            if (isset($apiData['vehicle']['model'])) {
                $formattedData['data']['vehicle']['model'] = $apiData['vehicle']['model'];
            }
            if (isset($apiData['vehicle']['year'])) {
                $formattedData['data']['vehicle']['year'] = $apiData['vehicle']['year'];
            }
            if (isset($apiData['vehicle']['bodyType'])) {
                $formattedData['data']['vehicle']['body_type'] = $apiData['vehicle']['bodyType'];
            }
            if (isset($apiData['vehicle']['engineNumber'])) {
                $formattedData['data']['vehicle']['engine_number'] = $apiData['vehicle']['engineNumber'];
            }
            if (isset($apiData['vehicle']['color'])) {
                $formattedData['data']['vehicle']['color'] = $apiData['vehicle']['color'];
            } elseif (isset($apiData['vehicle']['colour'])) {
                $formattedData['data']['vehicle']['color'] = $apiData['vehicle']['colour'];
            }
            if (isset($apiData['vehicle']['transmission'])) {
                $formattedData['data']['vehicle']['transmission'] = $apiData['vehicle']['transmission'];
            } elseif (isset($apiData['vehicle']['gearbox'])) {
                $formattedData['data']['vehicle']['transmission'] = $apiData['vehicle']['gearbox'];
            } elseif (isset($apiData['vehicle']['transmissionType'])) {
                $formattedData['data']['vehicle']['transmission'] = $apiData['vehicle']['transmissionType'];
            }
            
            if (isset($apiData['vehicle']['fuelType'])) {
                $formattedData['data']['vehicle']['fuel_type'] = $apiData['vehicle']['fuelType'];
            } elseif (isset($apiData['vehicle']['fuel'])) {
                $formattedData['data']['vehicle']['fuel_type'] = $apiData['vehicle']['fuel'];
            } elseif (isset($apiData['vehicle']['fuel_type'])) {
                $formattedData['data']['vehicle']['fuel_type'] = $apiData['vehicle']['fuel_type'];
            }
            
            if (isset($apiData['vehicle']['registrationNumber'])) {
                $formattedData['data']['vehicle']['registration'] = $apiData['vehicle']['registrationNumber'];
            } elseif (isset($apiData['vehicle']['registration'])) {
                $formattedData['data']['vehicle']['registration'] = $apiData['vehicle']['registration'];
            }
            
            if (isset($apiData['vehicle']['state'])) {
                $formattedData['data']['vehicle']['state'] = $apiData['vehicle']['state'];
            }
        }
        
        if (isset($apiData['ppsr']) && is_array($apiData['ppsr'])) {
            if (isset($apiData['ppsr']['securityInterests']) && is_array($apiData['ppsr']['securityInterests'])) {
                foreach ($apiData['ppsr']['securityInterests'] as $interest) {
                    $formattedData['data']['ppsr']['security_interests'][] = [
                        'registration_number' => isset($interest['registrationNumber']) ? $interest['registrationNumber'] : 'N/A',
                        'registration_date' => isset($interest['date']) ? $interest['date'] : 'N/A',
                        'expiry_date' => isset($interest['expiryDate']) ? $interest['expiryDate'] : 'N/A',
                        'secured_party' => isset($interest['securedParty']) ? $interest['securedParty'] : 'N/A',
                        'collateral_class' => 'Motor Vehicle',
                        'status' => isset($interest['status']) ? $interest['status'] : 'Current'
                    ];
                }
            }
            
            if (isset($apiData['ppsr']['writtenOff'])) {
                $formattedData['data']['ppsr']['written_off'] = $apiData['ppsr']['writtenOff'] === true;
                
                if ($formattedData['data']['ppsr']['written_off'] && isset($apiData['ppsr']['writtenOffDetails']) && is_array($apiData['ppsr']['writtenOffDetails'])) {
                    $formattedData['data']['ppsr']['written_off_details'] = [
                        'date' => isset($apiData['ppsr']['writtenOffDetails']['date']) ? $apiData['ppsr']['writtenOffDetails']['date'] : date('Y-m-d'),
                        'type' => isset($apiData['ppsr']['writtenOffDetails']['type']) ? $apiData['ppsr']['writtenOffDetails']['type'] : 'Unknown',
                        'jurisdiction' => isset($apiData['ppsr']['writtenOffDetails']['jurisdiction']) ? $apiData['ppsr']['writtenOffDetails']['jurisdiction'] : 'Unknown'
                    ];
                } elseif ($formattedData['data']['ppsr']['written_off']) {
                    $formattedData['data']['ppsr']['written_off_details'] = [
                        'date' => date('Y-m-d'),
                        'type' => 'Unknown',
                        'jurisdiction' => 'Unknown'
                    ];
                }
            }
            
            if (isset($apiData['ppsr']['stolen'])) {
                $formattedData['data']['ppsr']['stolen'] = $apiData['ppsr']['stolen'] === true;
            }
        }
    }
    
    return $formattedData;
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
            <p>Get Full Report -  Payment Success</p>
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
                        <input type="text" class="form-control" id="search_value" readonly name="search_value" value="<?=$_GET['identifier'];?>" placeholder="e.g., WBAPG76G49NXXXXXX or ABC123" required>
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
                    
                    <button type="submit" class="btn btn-succes btn-block" id="yourButtonId">Please Wait..</button>
                </form>
            </div>
        <?php else: ?>
            <!-- Search Results -->
            <div class="results-container">

                
                <?php if (!$searchResults['success']): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($searchResults['error']); ?>
                    </div>
                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="btn btn-primary">Back to Search</a>
                <?php else: ?>
                    <?php $data = $searchResults['data']; ?>
                    
                    <div class="certificate-info">
                       
                        
                        
                        <?php if (isset($data['transactionId'])): ?>
                            <div class="mt-3">
                                <a href="certificate.php?transaction_id=<?php echo htmlspecialchars($data['transactionId']); ?>" class="btn btn-success btn-block" id="downloadss">Download Certificate</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="vehicle-info hidden" style="display:none;">
                        <h4>Vehicle Information</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <?php if (isset($data['vehicle']['vin'])): ?>
                                    <p><strong>VIN:</strong> <?php echo htmlspecialchars($data['vehicle']['vin']); ?></p>
                                <?php endif; ?>
                                
                                <?php if (isset($data['vehicle']['registration'])): ?>
                                    <p><strong>Registration:</strong> <?php echo htmlspecialchars($data['vehicle']['registration']); ?></p>
                                    <?php if (isset($data['vehicle']['state'])): ?>
                                        <p><strong>State:</strong> <?php echo htmlspecialchars($data['vehicle']['state']); ?></p>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <p><strong>Make:</strong> <?php echo isset($data['vehicle']['make']) && $data['vehicle']['make'] !== 'N/A' ? htmlspecialchars($data['vehicle']['make']) : 'N/A'; ?></p>
                                <p><strong>Model:</strong> <?php echo isset($data['vehicle']['model']) && $data['vehicle']['model'] !== 'N/A' ? htmlspecialchars($data['vehicle']['model']) : 'N/A'; ?></p>
                                <p><strong>Year:</strong> <?php echo isset($data['vehicle']['year']) && $data['vehicle']['year'] !== 'N/A' ? htmlspecialchars($data['vehicle']['year']) : 'N/A'; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Body Type:</strong> <?php echo isset($data['vehicle']['body_type']) && $data['vehicle']['body_type'] !== 'N/A' ? htmlspecialchars($data['vehicle']['body_type']) : 'N/A'; ?></p>
                                <p><strong>Engine Number:</strong> <?php echo isset($data['vehicle']['engine_number']) && $data['vehicle']['engine_number'] !== 'N/A' ? htmlspecialchars($data['vehicle']['engine_number']) : 'N/A'; ?></p>
                                <p><strong>Color:</strong> <?php echo isset($data['vehicle']['color']) && $data['vehicle']['color'] !== 'N/A' ? htmlspecialchars($data['vehicle']['color']) : 'N/A'; ?></p>
                                <p><strong>Transmission:</strong> <?php echo isset($data['vehicle']['transmission']) && $data['vehicle']['transmission'] !== 'N/A' ? htmlspecialchars($data['vehicle']['transmission']) : 'N/A'; ?></p>
                                <p><strong>Fuel Type:</strong> <?php echo isset($data['vehicle']['fuel_type']) && $data['vehicle']['fuel_type'] !== 'N/A' ? htmlspecialchars($data['vehicle']['fuel_type']) : 'N/A'; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isset($data['ppsr']['stolen']) && $data['ppsr']['stolen']): ?>
                        <div class="alert-stolen" style="display:none;">
                            <h4>⚠️ This vehicle has been reported as stolen</h4>
                            <p>This vehicle appears on a stolen vehicle register. You should not proceed with any purchase until this matter is resolved.</p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($data['ppsr']['written_off']) && $data['ppsr']['written_off']): ?>
                        <div class="alert-written-off" style="display:none;">
                            <h4>⚠️ This vehicle has been written off</h4>
                            <?php if (isset($data['ppsr']['written_off_details'])): ?>
                                <p><strong>Date:</strong> <?php echo isset($data['ppsr']['written_off_details']['date']) ? htmlspecialchars($data['ppsr']['written_off_details']['date']) : 'N/A'; ?></p>
                                <p><strong>Type:</strong> <?php echo isset($data['ppsr']['written_off_details']['type']) ? htmlspecialchars($data['ppsr']['written_off_details']['type']) : 'N/A'; ?></p>
                                <p><strong>Jurisdiction:</strong> <?php echo isset($data['ppsr']['written_off_details']['jurisdiction']) ? htmlspecialchars($data['ppsr']['written_off_details']['jurisdiction']) : 'N/A'; ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="security-interests" style="display:none;">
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
                    
                    <div class="mt-4" style="display:none;">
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
    
    <script>
  window.addEventListener('load', function () {
    document.getElementById('yourButtonId')?.click();
     const interval = setInterval(() => {
    const button = document.getElementById('downloadss');
    if (button) {
      button.click();
      clearInterval(interval); // Stop checking after click
    }
  }, 2000); // Check every 2 seconds
  });
</script>

</body>
</html>
