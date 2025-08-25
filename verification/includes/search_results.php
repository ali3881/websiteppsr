<?php
/**
 * Search Results Page
 * 
 * This file displays the search results after successful payment.
 */

require_once 'includes/functions.php';
require_once 'includes/config.php';
require_once 'includes/api_client.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['search_params'])) {
    header('Location: index.php?page=search&error=no_search_params');
    exit;
}

$searchParams = $_SESSION['search_params'];
$identifier = $searchParams['identifier'];
$state = $searchParams['state'];
$searchType = $searchParams['type'];
$reference = $searchParams['reference'] ?? '';
$paymentId = $searchParams['payment_id'] ?? '';

$searchResults = null;
$error = null;

try {
    if ($searchType === 'vin') {
        $searchResults = performVinSearch($identifier);
    } else {
        $searchResults = performRegistrationSearch($identifier, $state);
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}

include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h2 class="h4 mb-0">PPSR Search Results</h2>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h3 class="h5">Search Details</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Reference:</strong> <?php echo htmlspecialchars($reference); ?></p>
                                <p><strong>Search Type:</strong> <?php echo $searchType === 'vin' ? 'VIN' : 'Registration'; ?></p>
                                <p><strong>Identifier:</strong> <?php echo htmlspecialchars($identifier); ?></p>
                                <?php if ($searchType !== 'vin'): ?>
                                <p><strong>State:</strong> <?php echo htmlspecialchars($state); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Search Date:</strong> <?php echo date('d/m/Y H:i:s'); ?></p>
                                <p><strong>Payment ID:</strong> <?php echo htmlspecialchars($paymentId); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <h4 class="alert-heading">Error</h4>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    </div>
                    <?php elseif ($searchResults): ?>
                    <div class="search-results">
                        <h3 class="h5 mb-3">Search Results</h3>
                        
                        <?php if (isset($searchResults['status']) && $searchResults['status'] === 'success'): ?>
                            <?php if (isset($searchResults['data']) && !empty($searchResults['data'])): ?>
                                <div class="alert alert-info">
                                    <h4 class="alert-heading">Security Interest Found</h4>
                                    <p>This search has revealed one or more security interests registered against the searched identifier.</p>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Registration Number</th>
                                                <th>Registration Date</th>
                                                <th>Secured Party</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($searchResults['data'] as $result): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($result['registration_number'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars($result['registration_date'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars($result['secured_party'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars($result['status'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-4">
                                    <a href="download_certificate.php?reference=<?php echo urlencode($reference); ?>" class="btn btn-success">
                                        <i class="fas fa-download me-2"></i> Download Certificate
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success">
                                    <h4 class="alert-heading">No Security Interest Found</h4>
                                    <p>This search has not revealed any security interests registered against the searched identifier.</p>
                                </div>
                                
                                <div class="mt-4">
                                    <a href="download_certificate.php?reference=<?php echo urlencode($reference); ?>" class="btn btn-success">
                                        <i class="fas fa-download me-2"></i> Download Certificate
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <h4 class="alert-heading">Search Processing</h4>
                                <p>Your search is being processed. Please check back later or contact support if this message persists.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        <h4 class="alert-heading">No Results</h4>
                        <p>No search results are available. Please try again or contact support if this issue persists.</p>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="index.php?page=search" class="btn btn-outline-primary">
                            <i class="fas fa-search me-2"></i> New Search
                        </a>
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i> Return to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
