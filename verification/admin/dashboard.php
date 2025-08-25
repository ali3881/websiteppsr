<?php
/**
 * Admin Dashboard Page
 * 
 * This file contains the admin dashboard for the PPSR website.
 * It displays system status, statistics, and recent activity.
 */

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: index.php');
    exit;
}

require_once 'includes/config.php';
global $conn;

$totalUsers = 0;
$totalSearches = 0;
$totalPayments = 0;
$totalRevenue = 0;

$userQuery = "SELECT COUNT(*) as total FROM users";
$userResult = $conn->query($userQuery);
if ($userResult && $userResult->num_rows > 0) {
    $row = $userResult->fetch_assoc();
    $totalUsers = $row['total'];
}

$searchQuery = "SELECT COUNT(*) as total FROM searches";
$searchResult = $conn->query($searchQuery);
if ($searchResult && $searchResult->num_rows > 0) {
    $row = $searchResult->fetch_assoc();
    $totalSearches = $row['total'];
}

$paymentQuery = "SELECT COUNT(*) as total, SUM(amount) as revenue FROM payments";
$paymentResult = $conn->query($paymentQuery);
if ($paymentResult && $paymentResult->num_rows > 0) {
    $row = $paymentResult->fetch_assoc();
    $totalPayments = $row['total'] ?: 0;
    $totalRevenue = $row['revenue'] ?: 0;
}

$recentUsers = [];
$recentUsersQuery = "SELECT id, name, email, created_at FROM users ORDER BY created_at DESC LIMIT 5";
$recentUsersResult = $conn->query($recentUsersQuery);
if ($recentUsersResult && $recentUsersResult->num_rows > 0) {
    while ($row = $recentUsersResult->fetch_assoc()) {
        $recentUsers[] = $row;
    }
}

$recentSearches = [];
$recentSearchesQuery = "SELECT s.id, s.search_type, s.search_value, s.created_at, u.email 
                        FROM searches s 
                        LEFT JOIN users u ON s.user_id = u.id 
                        ORDER BY s.created_at DESC LIMIT 5";
$recentSearchesResult = $conn->query($recentSearchesQuery);
if ($recentSearchesResult && $recentSearchesResult->num_rows > 0) {
    while ($row = $recentSearchesResult->fetch_assoc()) {
        $recentSearches[] = $row;
    }
}

$recentPayments = [];
$recentPaymentsQuery = "SELECT p.id, p.amount, p.payment_method, p.status, p.created_at, u.email 
                        FROM payments p 
                        LEFT JOIN users u ON p.user_id = u.id 
                        ORDER BY p.created_at DESC LIMIT 5";
$recentPaymentsResult = $conn->query($recentPaymentsQuery);
if ($recentPaymentsResult && $recentPaymentsResult->num_rows > 0) {
    while ($row = $recentPaymentsResult->fetch_assoc()) {
        $recentPayments[] = $row;
    }
}

$dbConnected = ($conn && !$conn->connect_error);
$apiConnected = false;
$stripeConnected = false;

if (function_exists('checkApiConnection')) {
    $apiConnected = checkApiConnection();
} else {
    $apiConnected = false;
}

if (defined('STRIPE_SECRET_KEY') && !empty(STRIPE_SECRET_KEY)) {
    $stripeConnected = true;
}
?>

<div class="container-fluid py-4">
    <h1 class="h2 mb-4 text-primary">Admin Panel</h1>
    
    <!-- Admin Navigation Tabs -->
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link <?php echo !isset($_GET['tab']) || $_GET['tab'] === 'dashboard' ? 'active bg-primary text-white' : ''; ?>" href="index.php?page=admin&tab=dashboard">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] === 'users' ? 'active' : ''; ?>" href="index.php?page=admin&tab=users">Users</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] === 'searches' ? 'active' : ''; ?>" href="index.php?page=admin&tab=searches">Searches</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] === 'payments' ? 'active' : ''; ?>" href="index.php?page=admin&tab=payments">Payments</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] === 'api_logs' ? 'active' : ''; ?>" href="index.php?page=admin&tab=api_logs">API Logs</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] === 'contact_messages' ? 'active' : ''; ?>" href="index.php?page=admin&tab=contact_messages">Contact Messages</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] === 'pages' ? 'active' : ''; ?>" href="index.php?page=admin&tab=pages">Pages</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] === 'settings' ? 'active' : ''; ?>" href="index.php?page=admin&tab=settings">Settings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] === 'xml_manager' ? 'active' : ''; ?>" href="index.php?page=admin&tab=xml_manager">XML Manager</a>
        </li>
    </ul>
    
    <!-- Connection Status -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h3 class="h5 mb-0">Connection Status</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-database fa-2x me-3"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h4 class="h6 mb-0">Database</h4>
                                    <?php if ($dbConnected): ?>
                                        <span class="badge bg-success">Connected</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Disconnected</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-cloud fa-2x me-3"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h4 class="h6 mb-0">PPSR API</h4>
                                    <?php if ($apiConnected): ?>
                                        <span class="badge bg-success">Connected</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Disconnected</span>
                                        <small class="d-block mt-1">Using Real XML Data</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fab fa-stripe fa-2x me-3"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h4 class="h6 mb-0">Stripe API</h4>
                                    <?php if ($stripeConnected): ?>
                                        <span class="badge bg-success">Connected</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Disconnected</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="index.php?page=admin&tab=settings" class="btn btn-sm btn-primary">
                            <i class="fas fa-cog me-1"></i> Configure Data Source
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-users fa-2x text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="h5 mb-0">Total Users</h3>
                            <p class="display-6 mb-0"><?php echo $totalUsers; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-search fa-2x text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="h5 mb-0">Total Searches</h3>
                            <p class="display-6 mb-0"><?php echo $totalSearches; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-credit-card fa-2x text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="h5 mb-0">Total Payments</h3>
                            <p class="display-6 mb-0"><?php echo $totalPayments; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-dollar-sign fa-2x text-primary me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="h5 mb-0">Total Revenue</h3>
                            <p class="display-6 mb-0">$<?php echo number_format($totalRevenue, 2); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Users -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h3 class="h5 mb-0">Recent Users</h3>
            <a href="index.php?page=admin&tab=users" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <?php if (count($recentUsers) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentUsers as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo $user['name']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted mb-0">No users found.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Recent Searches -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h3 class="h5 mb-0">Recent Searches</h3>
            <a href="index.php?page=admin&tab=searches" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <?php if (count($recentSearches) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Type</th>
                                <th>Value</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentSearches as $search): ?>
                                <tr>
                                    <td><?php echo $search['id']; ?></td>
                                    <td><?php echo $search['email']; ?></td>
                                    <td><?php echo ucfirst($search['search_type']); ?></td>
                                    <td><?php echo $search['search_value']; ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($search['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted mb-0">No searches found.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Recent Payments -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h3 class="h5 mb-0">Recent Payments</h3>
            <a href="index.php?page=admin&tab=payments" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <?php if (count($recentPayments) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Method</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPayments as $payment): ?>
                                <tr>
                                    <td><?php echo $payment['id']; ?></td>
                                    <td><?php echo $payment['email']; ?></td>
                                    <td><?php echo ucfirst($payment['payment_method']); ?></td>
                                    <td>$<?php echo number_format($payment['amount'], 2); ?></td>
                                    <td>
                                        <?php if ($payment['status'] === 'completed'): ?>
                                            <span class="badge bg-success">Completed</span>
                                        <?php elseif ($payment['status'] === 'pending'): ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Failed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('Y-m-d', strtotime($payment['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted mb-0">No payments found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
