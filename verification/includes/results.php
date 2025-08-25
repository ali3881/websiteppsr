<?php
/**
 * Test Results Page - BlueFlag API Version
 * 
 * This file displays the search results from the BlueFlag API.
 * It's part of the test version that skips the payment step.
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['search_result']) || !isset($_SESSION['search_input']) || !isset($_SESSION['search_type'])) {
    header('Location: test_search.php?error=' . urlencode('No search result found. Please perform a search first.'));
    exit;
}

$searchResult = $_SESSION['search_result'];
$searchInput = $_SESSION['search_input'];
$searchType = $_SESSION['search_type'];
$state = $_SESSION['search_state'] ?? null;

$vehicleData = $searchResult['data'];

function formatDate($date) {
    if (empty($date)) return 'N/A';
    return date('d/m/Y', strtotime($date));
}

function formatCurrency($amount) {
    if (empty($amount)) return 'N/A';
    return '$' . number_format($amount, 2);
}

function formatBoolean($value) {
    if ($value === true) return 'Yes';
    if ($value === false) return 'No';
    return 'Unknown';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPSR Test Results</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2, h3 {
            color: #007bff;
        }
        .report-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .report-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .report-section:last-child {
            border-bottom: none;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .report-table th, .report-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .report-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .report-table tr:hover {
            background-color: #f5f5f5;
        }
        .status-good {
            color: #28a745;
            font-weight: bold;
        }
        .status-warning {
            color: #ffc107;
            font-weight: bold;
        }
        .status-danger {
            color: #dc3545;
            font-weight: bold;
        }
        .btn {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .report-meta {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 20px;
        }
        .report-disclaimer {
            font-size: 12px;
            color: #6c757d;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="report-header">
            <h1>PPSR Security Check</h1>
            <h2>Vehicle Report</h2>
            <p class="report-meta">
                Report generated on: <?php echo date('d/m/Y H:i:s'); ?><br>
                Report ID: <?php echo md5($searchInput . time()); ?>
            </p>
        </div>
        
        <div class="report-section">
            <h3>Search Details</h3>
            <table class="report-table">
                <tr>
                    <th>Search Type:</th>
                    <td><?php echo ucfirst($searchType); ?> Search</td>
                </tr>
                <?php if ($searchType === 'vin'): ?>
                <tr>
                    <th>VIN:</th>
                    <td><?php echo htmlspecialchars($searchInput); ?></td>
                </tr>
                <?php else: ?>
                <tr>
                    <th>Registration:</th>
                    <td><?php echo htmlspecialchars($searchInput); ?></td>
                </tr>
                <tr>
                    <th>State:</th>
                    <td><?php echo htmlspecialchars($state); ?></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
        
        <div class="report-section">
            <h3>Vehicle Details</h3>
            <table class="report-table">
                <tr>
                    <th>Make:</th>
                    <td><?php echo htmlspecialchars($vehicleData['make'] ?? 'N/A'); ?></td>
                </tr>
                <tr>
                    <th>Model:</th>
                    <td><?php echo htmlspecialchars($vehicleData['model'] ?? 'N/A'); ?></td>
                </tr>
                <tr>
                    <th>Year:</th>
                    <td><?php echo htmlspecialchars($vehicleData['year'] ?? 'N/A'); ?></td>
                </tr>
                <tr>
                    <th>Engine:</th>
                    <td><?php echo htmlspecialchars($vehicleData['engine'] ?? 'N/A'); ?></td>
                </tr>
                <tr>
                    <th>Transmission:</th>
                    <td><?php echo htmlspecialchars($vehicleData['transmission'] ?? 'N/A'); ?></td>
                </tr>
                <tr>
                    <th>Body Type:</th>
                    <td><?php echo htmlspecialchars($vehicleData['body_type'] ?? 'N/A'); ?></td>
                </tr>
                <tr>
                    <th>Color:</th>
                    <td><?php echo htmlspecialchars($vehicleData['color'] ?? 'N/A'); ?></td>
                </tr>
            </table>
        </div>
        
        <div class="report-section">
            <h3>PPSR Status</h3>
            <table class="report-table">
                <tr>
                    <th>Stolen Status:</th>
                    <td class="<?php echo isset($vehicleData['stolen']) && $vehicleData['stolen'] ? 'status-danger' : 'status-good'; ?>">
                        <?php echo formatBoolean($vehicleData['stolen'] ?? null); ?>
                    </td>
                </tr>
                <tr>
                    <th>Written-Off Status:</th>
                    <td class="<?php echo isset($vehicleData['written_off']) && $vehicleData['written_off'] ? 'status-danger' : 'status-good'; ?>">
                        <?php echo formatBoolean($vehicleData['written_off'] ?? null); ?>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="report-section">
            <h3>Security Interests</h3>
            <?php if (isset($vehicleData['security_interests']) && !empty($vehicleData['security_interests'])): ?>
                <table class="report-table">
                    <tr>
                        <th>Secured Party</th>
                        <th>Registration Date</th>
                        <th>Expiry Date</th>
                    </tr>
                    <?php foreach ($vehicleData['security_interests'] as $interest): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($interest['secured_party'] ?? 'N/A'); ?></td>
                        <td><?php echo formatDate($interest['registration_date'] ?? ''); ?></td>
                        <td><?php echo formatDate($interest['expiry_date'] ?? ''); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p class="status-good">No security interests found.</p>
            <?php endif; ?>
        </div>
        
        <a href="test_search.php" class="btn">New Search</a>
        
        <div class="report-disclaimer">
            <p><strong>Disclaimer:</strong> This is a test report and does not contain real data. In a production environment, this report would contain actual data from the BlueFlag API. The information provided in this report is for testing purposes only and should not be relied upon for any decision-making.</p>
        </div>
    </div>
</body>
</html>
