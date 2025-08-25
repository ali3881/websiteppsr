<?php
/**
 * Dashboard page for PPSR Check Australia
 * Shows user's recent searches and account information
 */

// Set page title
$pageTitle = 'My Dashboard | PPSR Check Australia';
$metaDescription = 'View your past PPSR searches, manage your account, and perform new searches';

// Include authentication check
require_once '../includes/auth_check.php';

// Initialize database and classes
$db = new Database();
$search = new Search($db);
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

// Get user's recent payments
$recentPayments = $payment->getByUserId($userId, 5, 0);
?>

<!-- Page Header -->
<div class="page-header" style="background-color: #f8f9fa; padding: 30px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1>My Dashboard</h1>
                <p class="lead">Welcome back, <?php echo htmlspecialchars($_SESSION['user']['first_name']); ?>!</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="/pages/search.php" class="btn btn-primary">
                    <i class="fas fa-search"></i> New Search
                </a>
                <a href="/pages/profile.php" class="btn btn-secondary">
                    <i class="fas fa-user"></i> My Profile
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Content -->
<section class="dashboard">
    <div class="container">
        <!-- Quick Stats -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="dashboard-card text-center">
                    <h3 class="mb-0"><?php echo $totalSearches; ?></h3>
                    <p class="text-muted">Total Searches</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="dashboard-card text-center">
                    <h3 class="mb-0"><?php echo count($recentPayments); ?></h3>
                    <p class="text-muted">Recent Transactions</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="dashboard-card text-center">
                    <h3 class="mb-0">
                        <?php 
                        $accountAge = floor((time() - strtotime($_SESSION['user']['created_at'])) / 86400);
                        echo $accountAge;
                        ?>
                    </h3>
                    <p class="text-muted">Days as Member</p>
                </div>
            </div>
        </div>
        
        <!-- Recent Searches -->
        <div class="dashboard-card">
            <div class="dashboard-header">
                <h3>Recent PPSR Searches</h3>
                <?php if ($totalSearches > 0): ?>
                <a href="/pages/reports.php" class="btn btn-sm btn-primary">View All Reports</a>
                <?php endif; ?>
            </div>
            
            <div class="search-history">
                <?php if (empty($searches)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <p>You haven't performed any searches yet.</p>
                        <a href="/pages/search.php" class="btn btn-primary">Perform Your First Search</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>VIN/Search Value</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($searches as $search): ?>
                                <tr>
                                    <td><?php echo date('d M Y, H:i', strtotime($search['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($search['search_value']); ?></td>
                                    <td><?php echo htmlspecialchars($search['search_type']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $search['status'] === 'completed' ? 'bg-success' : ($search['status'] === 'failed' ? 'bg-danger' : 'bg-warning'); ?>">
                                            <?php echo ucfirst($search['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <?php if ($search['status'] === 'completed' && $payment->isSearchPaid($search['id'])): ?>
                                                <a href="/pages/search_results.php?id=<?php echo $search['id']; ?>" class="btn btn-outline-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                                <a href="/reports/generate_pdf.php?id=<?php echo $search['id']; ?>" class="btn btn-outline-secondary" target="_blank">
                                                    <i class="fas fa-file-pdf"></i> PDF
                                                </a>
                                            <?php elseif ($search['status'] === 'completed'): ?>
                                                <a href="/payment/process.php?search_id=<?php echo $search['id']; ?>" class="btn btn-outline-success">
                                                    <i class="fas fa-credit-card"></i> Pay
                                                </a>
                                            <?php elseif ($search['status'] === 'pending'): ?>
                                                <span class="text-muted">Processing...</span>
                                            <?php else: ?>
                                                <span class="text-danger">Failed</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <nav aria-label="Search history pagination">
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
        </div>
        
        <!-- Recent Transactions -->
        <div class="row mt-4">
            <div class="col-md-6 mb-4">
                <div class="dashboard-card h-100">
                    <h3>Recent Transactions</h3>
                    
                    <?php if (empty($recentPayments)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                            <p>No recent transactions found.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentPayments as $payment): ?>
                                    <tr>
                                        <td><?php echo date('d M Y', strtotime($payment['created_at'])); ?></td>
                                        <td>$<?php echo number_format($payment['amount'], 2); ?></td>
                                        <td>
                                            <span class="badge <?php echo $payment['status'] === 'completed' ? 'bg-success' : ($payment['status'] === 'failed' ? 'bg-danger' : 'bg-warning'); ?>">
                                                <?php echo ucfirst($payment['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-md-6 mb-4">
                <div class="dashboard-card h-100">
                    <h3>Quick Links</h3>
                    
                    <div class="list-group">
                        <a href="/pages/search.php" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">New PPSR Search</h5>
                                <i class="fas fa-search"></i>
                            </div>
                            <p class="mb-1">Search the PPSR database for a vehicle</p>
                        </a>
                        
                        <a href="/pages/reports.php" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">My Reports</h5>
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <p class="mb-1">View and download your past reports</p>
                        </a>
                        
                        <a href="/pages/profile.php" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">My Profile</h5>
                                <i class="fas fa-user-cog"></i>
                            </div>
                            <p class="mb-1">Update your account information</p>
                        </a>
                        
                        <?php if ($_SESSION['user']['is_admin']): ?>
                        <a href="/admin/index.php" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">Admin Panel</h5>
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            <p class="mb-1">Access administration functions</p>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Need Help -->
        <div class="dashboard-card">
            <h3>Need Help?</h3>
            <div class="row">
                <div class="col-md-6">
                    <p>If you have any questions about your PPSR searches or reports, our customer support team is here to help.</p>
                    <a href="/pages/contact.php" class="btn btn-primary">Contact Support</a>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle"></i> Did You Know?</h5>
                        <p>You can perform searches on multiple vehicles and access all your reports anytime from your dashboard.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
