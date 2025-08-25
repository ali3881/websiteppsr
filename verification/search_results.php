<?php
/**
 * Search Results Page
 * 
 * This file displays the results of a PPSR search after successful payment.
 */

require_once 'includes/config.php';
require_once 'includes/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['formatted_results']) || !isset($_SESSION['search_identifier'])) {
    header('Location: index.php?page=search&error=no_results');
    exit;
}

$searchResults = $_SESSION['formatted_results'];
$identifier = $_SESSION['search_identifier'];
$searchType = $_SESSION['search_type'] ?? 'unknown';
$state = $_SESSION['search_state'] ?? null;

include_once 'includes/header.php';
?>

<div class="container">
    <h1>PPSR Search Results</h1>
    
    <?php if (!$searchResults['success']): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($searchResults['error']); ?>
        </div>
        <a href="index.php?page=search" class="btn btn-primary">Back to Search</a>
    <?php else: ?>
        <?php $data = $searchResults['data']; ?>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">PPSR Certificate Information</h4>
            </div>
            <div class="card-body">
                <p><strong>Search Date:</strong> <?php echo isset($data['ppsr']['search_date']) ? htmlspecialchars($data['ppsr']['search_date']) : date('Y-m-d'); ?></p>
                <p><strong>Certificate Number:</strong> <?php echo isset($data['ppsr']['search_certificate_number']) ? htmlspecialchars($data['ppsr']['search_certificate_number']) : 'N/A'; ?></p>
                
                <?php if (isset($data['transactionId'])): ?>
                    <div class="mt-3">
                        <a href="certificate.php?transaction_id=<?php echo htmlspecialchars($data['transactionId']); ?>" class="btn btn-primary" target="_blank">Download Certificate</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Vehicle Information</h4>
            </div>
            <div class="card-body">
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
        </div>
        
        <?php if (isset($data['ppsr']['stolen']) && $data['ppsr']['stolen']): ?>
            <div class="card mb-4 border-danger">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">⚠️ This vehicle has been reported as stolen</h4>
                </div>
                <div class="card-body">
                    <p>This vehicle appears on a stolen vehicle register. You should not proceed with any purchase until this matter is resolved.</p>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($data['ppsr']['written_off']) && $data['ppsr']['written_off']): ?>
            <div class="card mb-4 border-warning">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">⚠️ This vehicle has been written off</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($data['ppsr']['written_off_details'])): ?>
                        <p><strong>Date:</strong> <?php echo isset($data['ppsr']['written_off_details']['date']) ? htmlspecialchars($data['ppsr']['written_off_details']['date']) : 'N/A'; ?></p>
                        <p><strong>Type:</strong> <?php echo isset($data['ppsr']['written_off_details']['type']) ? htmlspecialchars($data['ppsr']['written_off_details']['type']) : 'N/A'; ?></p>
                        <p><strong>Jurisdiction:</strong> <?php echo isset($data['ppsr']['written_off_details']['jurisdiction']) ? htmlspecialchars($data['ppsr']['written_off_details']['jurisdiction']) : 'N/A'; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h4 class="mb-0">Security Interests</h4>
            </div>
            <div class="card-body">
                <?php if (empty($data['ppsr']['security_interests'])): ?>
                    <p>No security interests found for this vehicle.</p>
                <?php else: ?>
                    <div class="table-responsive">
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
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="index.php?page=search" class="btn btn-primary">New Search</a>
        </div>
    <?php endif; ?>
</div>

<?php include_once 'includes/footer.php'; ?>
