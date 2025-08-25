<?php
/**
 * Header template for PPSR Check Australia
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo isset($metaDescription) ? $metaDescription : 'Check vehicle security interests on the Australian Personal Property Securities Register (PPSR)'; ?>">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'PPSR Check Australia'; ?></title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <?php if (strpos($_SERVER['REQUEST_URI'], 'admin') !== false): ?>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css">
    <?php endif; ?>
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <a href="/">PPSR <span>Check Australia</span></a>
            </div>
            <div class="user-menu">
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="/pages/dashboard.php" class="btn btn-sm btn-primary">Dashboard</a>
                    <a href="/auth/logout.php" class="btn btn-sm btn-secondary">Logout</a>
                <?php else: ?>
                    <a href="/auth/login.php" class="btn btn-sm btn-primary">Login</a>
                    <a href="/auth/register.php" class="btn btn-sm btn-secondary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    
    <?php include_once 'navigation.php'; ?>
    
    <main>
        <?php
        // Display flash messages if any
        if (isset($_SESSION['flash_message'])) {
            $alertClass = 'alert-info';
            if (isset($_SESSION['flash_type'])) {
                switch ($_SESSION['flash_type']) {
                    case 'success':
                        $alertClass = 'alert-success';
                        break;
                    case 'error':
                        $alertClass = 'alert-danger';
                        break;
                    case 'warning':
                        $alertClass = 'alert-warning';
                        break;
                }
            }
            echo '<div class="container mt-3"><div class="alert ' . $alertClass . '">' . $_SESSION['flash_message'] . '</div></div>';
            
            // Clear the flash message
            unset($_SESSION['flash_message']);
            unset($_SESSION['flash_type']);
        }
        ?>
