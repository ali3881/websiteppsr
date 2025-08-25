<?php
/**
 * Reports page for PPSR Check Australia
 * Shows user's search reports
 */

// Set page title
$pageTitle = 'My Reports | PPSR Check Australia';
$metaDescription = 'View and download your PPSR search reports';

// Include authentication check
require_once '../includes/auth_check.php';

// Initialize database and classes
$db = new Database();
$search = new Search($db);
$report = new Report($db, $search);
$payment = new Payment($db);

// Get user ID from session
$userId = $_SESSION['user']['id'];

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get user's searches
$searches = $search->getByUserId($userId, $limit, $offset);
$totalSearches = $search->countByUserId($userId);

// Calculate total pages
$totalPages = ceil($totalSearches / $limit);

// Get completed and paid searches
$completedSearches = array_filter($searches, function($search) use ($payment) {
    return $search['status'] === 'completed' && $payment->isSearchPaid($search['id']);
});
?>

<!-- Page Header -->
<div class="page-header" style="background-color: #f8f9fa; padding: 30px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1>My Reports</h1>
                <p class="lead">View and download your PPSR search reports</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="/pages/dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <a href="/pages/search.php" class="btn btn-primary">
                    <i class="fas fa-search"></i> New Search
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Reports Section -->
<section class="section">
    <div class="container">
        <div class="dashboard-card">
            <div class="dashboard-header">
                <h2>Your PPSR Reports</h2>
            </div>
            
            <?php if (empty($completedSearches)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                    <h3>No Reports Found</h3>
                    <p>You don't have any completed PPSR reports yet.</p>
                    <a href="/pages/search.php" class="btn btn-primary mt-3">Perform a Search</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>VIN/Search Value</th>
                                <th>Type</th>
                                <th>Result</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($completedSearches as $search): 
                                // Get search result to determine if there's a security interest
                                $resultData = $search->getResultData($search['id']);
                                $hasSecurityInterest = false;
                                if ($resultData && !empty($resultData['data'])) {
                                    $responseData = $resultData['data'];
                                    $hasSecurityInterest = !empty($responseData['SearchBySerialNumberResponseMessage']['Registrations']);
                                }
                            ?>
                            <tr>
                                <td><?php echo date('d M Y, H:i', strtotime($search['created_at'])); ?></td>
                                <td><?php echo htmlspecialchars($search['search_value']); ?></td>
                                <td><?php echo htmlspecialchars($search['search_type']); ?></td>
                                <td>
                                    <span class="badge <?php echo $hasSecurityInterest ? 'bg-danger' : 'bg-success'; ?>">
                                        <?php echo $hasSecurityInterest ? 'Security Interest' : 'Clear'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/pages/search_results.php?id=<?php echo $search['id']; ?>" class="btn btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="/reports/generate_pdf.php?id=<?php echo $search['id']; ?>" class="btn btn-outline-danger" target="_blank">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </a>
                                        <a href="/reports/generate_html.php?id=<?php echo $search['id']; ?>" class="btn btn-outline-success" target="_blank">
                                            <i class="fas fa-file-code"></i> HTML
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <nav aria-label="Reports pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        
        <!-- Understanding Your Report -->
        <div class="dashboard-card mt-4">
            <h3>Understanding Your Report</h3>
            
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title text-success">
                                <i class="fas fa-check-circle"></i> Clear Report
                            </h5>
                            <p class="card-text">
                                A "Clear" result means that no security interests were found registered against the vehicle in the PPSR database at the time of the search. This suggests that there is no money owing on the vehicle that could affect your ownership rights.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title text-danger">
                                <i class="fas fa-exclamation-circle"></i> Security Interest Found
                            </h5>
                            <p class="card-text">
                                A "Security Interest" result means that one or more security interests were found registered against the vehicle. This could indicate an outstanding loan or other financial encumbrance. We recommend contacting the secured party before purchasing the vehicle.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info">
                <h5><i class="fas fa-info-circle"></i> Report Validity</h5>
                <p>PPSR reports represent the status of the vehicle at the time of the search. New security interests may be registered after your search. For the most current information, we recommend performing a new search close to the time of purchase.</p>
            </div>
        </div>
        
        <!-- Report Types -->
        <div class="dashboard-card mt-4">
            <h3>Report Types</h3>
            
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-file-pdf text-danger"></i> PDF Report
                            </h5>
                            <p class="card-text">
                                Our PDF reports are formatted for printing and formal documentation. They include all the search details, vehicle information, and any security interests found. PDF reports are ideal for providing to financial institutions or keeping as official records.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-file-code text-success"></i> HTML Report
                            </h5>
                            <p class="card-text">
                                HTML reports provide the same comprehensive information as PDF reports but in a web-friendly format. They are easy to view on any device and can be shared via email or social media. HTML reports include all search details and findings.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Need Help Section -->
<section class="section" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">Need Assistance?</h2>
        <p class="section-subtitle">Our support team is here to help</p>
        
        <div class="row">
            <div class="col-md-6 offset-md-3 text-center">
                <div class="card">
                    <div class="card-body">
                        <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                        <h3>Have questions about your report?</h3>
                        <p>Our customer support team can help you understand your search results and explain what they mean for your vehicle purchase.</p>
                        <a href="/pages/contact.php" class="btn btn-primary mt-3">Contact Support</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
