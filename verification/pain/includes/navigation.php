<?php
/**
 * Navigation template for PPSR Check Australia
 */

// Get current page
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$isAdminPage = strpos($_SERVER['REQUEST_URI'], 'admin') !== false;

// Define navigation items
$navItems = [
    ['text' => 'Home', 'url' => '/', 'active' => $currentPage === 'index'],
    ['text' => 'About PPSR', 'url' => '/pages/about.php', 'active' => $currentPage === 'about'],
    ['text' => 'Services', 'url' => '/pages/services.php', 'active' => $currentPage === 'services'],
    ['text' => 'Search', 'url' => '/pages/search.php', 'active' => $currentPage === 'search'],
    ['text' => 'Contact', 'url' => '/pages/contact.php', 'active' => $currentPage === 'contact']
];

// Admin navigation items
$adminNavItems = [
    ['text' => 'Dashboard', 'url' => '/admin/index.php', 'active' => $currentPage === 'index'],
    ['text' => 'Users', 'url' => '/admin/users.php', 'active' => $currentPage === 'users'],
    ['text' => 'Transactions', 'url' => '/admin/transactions.php', 'active' => $currentPage === 'transactions'],
    ['text' => 'Reports', 'url' => '/admin/reports.php', 'active' => $currentPage === 'reports'],
    ['text' => 'API Settings', 'url' => '/admin/api_settings.php', 'active' => $currentPage === 'api_settings'],
    ['text' => 'View Website', 'url' => '/', 'active' => false]
];
?>

<nav>
    <div class="container nav-container">
        <button class="mobile-menu-toggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <ul class="nav-menu">
            <?php if ($isAdminPage): ?>
                <?php foreach ($adminNavItems as $item): ?>
                    <li<?php echo $item['active'] ? ' class="active"' : ''; ?>>
                        <a href="<?php echo $item['url']; ?>"><?php echo $item['text']; ?></a>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <?php foreach ($navItems as $item): ?>
                    <li<?php echo $item['active'] ? ' class="active"' : ''; ?>>
                        <a href="<?php echo $item['url']; ?>"><?php echo $item['text']; ?></a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
        
        <?php if (isset($_SESSION['user']) && !$isAdminPage): ?>
            <ul class="nav-menu">
                <li<?php echo $currentPage === 'dashboard' ? ' class="active"' : ''; ?>>
                    <a href="/pages/dashboard.php">My Dashboard</a>
                </li>
                <?php if ($_SESSION['user']['is_admin']): ?>
                    <li>
                        <a href="/admin/index.php">Admin Panel</a>
                    </li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>
    </div>
</nav>
