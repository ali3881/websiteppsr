<?php
/**
 * Search Results page for PPSR Check Australia
 * Displays the results of a VIN search
 */

// Set page title
$pageTitle = 'Search Results | PPSR Check Australia';
$metaDescription = 'View the results of your PPSR vehicle check';

// Include authentication check
require_once '../includes/auth_check.php';

// Initialize database and classes
$db = new Database();
$search = new Search($db);
$report = new Report($db, $search);
$payment = new Payment($db);

// Get search ID from URL
$searchId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify that search exists and belongs to the user
if (!$searchId || !$search->belongsToUser($searchId, $_SESSION['user']['id'])) {
    // Set flash message
    $_SESSION['flash_message'] = 'Search not found or you do not have permission to view it.';
    $_SESSION['flash_type'] = 'error';
    
    // Redirect to dashboard
    header('Location: /pages/dashboard.php');
    exit;
}

// Check if search is paid for
$isPaid = $payment->isSearchPaid($searchId);

// If not paid, redirect to payment page
if (!$isPaid) {
    header('Location: /payment/process.php?search_id=' . $searchId);
    exit;
}

// Get search data
$searchData = $search->getById($searchId);
if (!$searchData) {
    // Set flash message
    $_SESSION['flash_message'] = 'Search data not found.';
    $_SESSION['flash_type'] = 'error';
    
    // Redirect to dashboard
    header('Location: /pages/dashboard.php');
    exit;
}

// Get search result data
$resultData = $search->getResultData($searchId);

// Generate reports if they don't exist
$pdfReport = $report->getReportBySearchId($searchId, 'pdf');
if (!$pdfReport) {
    $pdfResult = $report->generatePDF($searchId);
    if ($pdfResult['status']) {
        $pdfReport = [
            'id' => $pdfResult['report_id'],
            'file_path' => $pdfResult['file_path']
        ];
    }
}

$htmlReport = $report->getReportBySearchId($searchId, 'html');
if (!$htmlReport) {
    $htmlResult = $report->generateHTML($searchId);
    if ($htmlResult['status']) {
        $htmlReport = [
            'id' => $htmlResult['report_id'],
            'html' => $htmlResult['html']
        ];
    }
}

// Extract the data from search result
$hasSecurityInterest = false;
$vehicleDetails = [];
$registrations = [];

if ($resultData && !empty($resultData['data'])) {
    $responseData = $resultData['data'];
    
    // Check if there's a security interest
    if (!empty($responseData['SearchBySerialNumberResponseMessage']['Registrations'])) {
        $hasSecurityInterest = true;
        $registrations = $responseData['SearchBySerialNumberResponseMessage']['Registrations'];
    }
    
    // Get vehicle details
    if (!empty($responseData['SearchBySerialNumberResponseMessage']['VehicleDetails'])) {
        $vehicleDetails = $responseData['SearchBySerialNumberResponseMessage']['VehicleDetails'];
    }
}
?>

<!-- Page Header -->
<div class="page-header" style="background-color: #f8f9fa; padding: 30px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1>PPSR Search Results</h1>
                <p class="lead">Vehicle check for VIN: <?php echo htmlspecialchars($searchData['search_value']); ?></p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="btn-group">
                    <?php if ($pdfReport): ?>
                    <a href="/reports/generate_pdf.php?id=<?php echo $searchId; ?>" class="btn btn-primary" target="_blank">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </a>
                    <?php endif; ?>
                    <a href="/pages/dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search Results Section -->
<section class="section">
    <div class="container">
        <!-- Results Summary -->
        <div class="results-container mb-4">
            <div class="results-header">
                <h2 class="results-title">Search Summary</h2>
                <div class="results-actions">
                    <span class="badge <?php echo $searchData['status'] === 'completed' ? 'bg-success' : ($searchData['status'] === 'failed' ? 'bg-danger' : 'bg-warning'); ?>">
                        <?php echo ucfirst($searchData['status']); ?>
                    </span>
                </div>
            </div>
            
            <!-- Security Interest Status -->
            <div class="security-status <?php echo $hasSecurityInterest ? 'status-alert' : 'status-clear'; ?>">
                <?php if ($hasSecurityInterest): ?>
                    <i class="fas fa-exclamation-circle"></i> SECURITY INTEREST REGISTERED
                <?php else: ?>
                    <i class="fas fa-check-circle"></i> NO SECURITY INTEREST REGISTERED
                <?php endif; ?>
            </div>
            
            <!-- Basic Information -->
            <div class="result-section">
                <h3>Search Information</h3>
                <div class="info-row">
                    <div class="info-label">Search ID:</div>
                    <div class="info-value"><?php echo $searchId; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Search Date:</div>
                    <div class="info-value"><?php echo date('d M Y, h:i A', strtotime($searchData['created_at'])); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">VIN:</div>
                    <div class="info-value"><?php echo htmlspecialchars($searchData['search_value']); ?></div>
                </div>
                <?php if (!empty($searchData['api_reference'])): ?>
                <div class="info-row">
                    <div class="info-label">PPSR Reference:</div>
                    <div class="info-value"><?php echo htmlspecialchars($searchData['api_reference']); ?></div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Vehicle Details -->
            <?php if (!empty($vehicleDetails)): ?>
            <div class="result-section">
                <h3>Vehicle Details</h3>
                <?php if (!empty($vehicleDetails['Make'])): ?>
                <div class="info-row">
                    <div class="info-label">Make:</div>
                    <div class="info-value"><?php echo htmlspecialchars($vehicleDetails['Make']); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($vehicleDetails['Model'])): ?>
                <div class="info-row">
                    <div class="info-label">Model:</div>
                    <div class="info-value"><?php echo htmlspecialchars($vehicleDetails['Model']); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($vehicleDetails['Year'])): ?>
                <div class="info-row">
                    <div class="info-label">Year:</div>
                    <div class="info-value"><?php echo htmlspecialchars($vehicleDetails['Year']); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($vehicleDetails['EngineNumber'])): ?>
                <div class="info-row">
                    <div class="info-label">Engine Number:</div>
                    <div class="info-value"><?php echo htmlspecialchars($vehicleDetails['EngineNumber']); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($vehicleDetails['Registration'])): ?>
                <div class="info-row">
                    <div class="info-label">Registration:</div>
                    <div class="info-value"><?php echo htmlspecialchars($vehicleDetails['Registration']); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($vehicleDetails['Color'])): ?>
                <div class="info-row">
                    <div class="info-label">Color:</div>
                    <div class="info-value"><?php echo htmlspecialchars($vehicleDetails['Color']); ?></div>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <!-- Security Interests -->
            <div class="result-section">
                <h3>Security Interest Information</h3>
                
                <?php if ($hasSecurityInterest): ?>
                    <p>This vehicle has <?php echo count($registrations); ?> security interest registration(s) against it.</p>
                    
                    <?php foreach ($registrations as $index => $reg): ?>
                    <div class="card mb-3">
                        <div class="card-header bg-danger text-white">
                            <strong>Registration <?php echo $index + 1; ?></strong>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($reg['RegistrationNumber'])): ?>
                            <div class="info-row">
                                <div class="info-label">Registration Number:</div>
                                <div class="info-value"><?php echo htmlspecialchars($reg['RegistrationNumber']); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($reg['RegistrationDate'])): ?>
                            <div class="info-row">
                                <div class="info-label">Registration Date:</div>
                                <div class="info-value"><?php echo htmlspecialchars($reg['RegistrationDate']); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($reg['ExpiryDate'])): ?>
                            <div class="info-row">
                                <div class="info-label">Expiry Date:</div>
                                <div class="info-value"><?php echo htmlspecialchars($reg['ExpiryDate']); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($reg['SecuredParty'])): ?>
                            <div class="info-row">
                                <div class="info-label">Secured Party:</div>
                                <div class="info-value"><?php echo htmlspecialchars($reg['SecuredParty']); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($reg['CollateralDescription'])): ?>
                            <div class="info-row">
                                <div class="info-label">Collateral Description:</div>
                                <div class="info-value"><?php echo htmlspecialchars($reg['CollateralDescription']); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="info-row">
                                <div class="info-label">PMSI:</div>
                                <div class="info-value"><?php echo (!empty($reg['PMSI']) && $reg['PMSI'] == true) ? 'Yes' : 'No'; ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- Recommendation -->
                    <div class="alert alert-warning mt-4">
                        <h4 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Recommendation</h4>
                        <p>This vehicle has security interests registered against it. This means there is money owing on the vehicle or other financial encumbrances.</p>
                        <hr>
                        <p class="mb-0">We recommend you contact the secured party before purchasing this vehicle to ensure all debts are cleared.</p>
                    </div>
                    
                <?php else: ?>
                    <p>No security interests found for this vehicle in the PPSR database.</p>
                    
                    <!-- No Security Interest Notice -->
                    <div class="alert alert-success mt-4">
                        <h4 class="alert-heading"><i class="fas fa-check-circle"></i> Clear Report</h4>
                        <p>Based on the PPSR search, there are no security interests registered against this vehicle at the time of this search.</p>
                        <hr>
                        <p class="mb-0">This indicates that there is no money owing on the vehicle according to the PPSR database.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Disclaimer -->
            <div class="mt-5">
                <h5>Disclaimer</h5>
                <p class="small text-muted">
                    This report is based on information provided by the Personal Property Securities Register (PPSR). 
                    While every effort is made to ensure the accuracy of this report, PPSR Check Australia cannot guarantee 
                    the accuracy or completeness of the information. This report should be used as a guide only and should 
                    not be relied upon as a substitute for professional advice.
                </p>
                <p class="small text-muted">
                    Report generated on <?php echo date('d/m/Y H:i:s'); ?>
                </p>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="row mb-5">
            <div class="col-md-6">
                <a href="/pages/dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
            <div class="col-md-6 text-end">
                <?php if ($pdfReport): ?>
                <a href="/reports/generate_pdf.php?id=<?php echo $searchId; ?>" class="btn btn-primary" target="_blank">
                    <i class="fas fa-file-pdf"></i> Download PDF Report
                </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Related Services -->
        <div class="card">
            <div class="card-body">
                <h3>Need Another Search?</h3>
                <p>Perform another PPSR check on a different vehicle.</p>
                <a href="/pages/search.php" class="btn btn-primary">New Search</a>
            </div>
        </div>
    </div>
</section>
