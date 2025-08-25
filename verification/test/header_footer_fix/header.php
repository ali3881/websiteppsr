<?php
/**
 * Header Template
 * 
 * This file contains the header template for the PPSR website.
 * It includes the HTML doctype, head section, and navigation.
 */

$currentPage = isset($_GET['page']) ? $_GET['page'] : 'home';
$loggedIn = isset($_SESSION['user_id']) ? true : false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('SITE_NAME') ? SITE_NAME : 'PPSR Australia'; ?> - <?php echo ucfirst($currentPage); ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: <?php echo defined('PRIMARY_COLOR') ? PRIMARY_COLOR : '#0056b3'; ?>;
            --secondary-color: <?php echo defined('SECONDARY_COLOR') ? SECONDARY_COLOR : '#6c757d'; ?>;
            --background-color: <?php echo defined('BACKGROUND_COLOR') ? BACKGROUND_COLOR : '#f8f9fa'; ?>;
            --text-color: <?php echo defined('TEXT_COLOR') ? TEXT_COLOR : '#212529'; ?>;
        }
        
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: var(--background-color);
            padding-top: 76px;
        }
        
        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-brand img {
            max-height: 40px;
        }
        
        .navbar-nav .nav-link {
            color: var(--text-color);
            font-weight: 500;
            padding: 0.5rem 1rem;
        }
        
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary-color);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #004494;
            border-color: #004494;
        }
        
        .container {
            padding: 20px 15px;
        }
        
        h1, h2, h3 {
            color: var(--primary-color);
        }
        
        .alert {
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .footer {
            background-color: #fff;
            padding: 40px 0;
            margin-top: 50px;
            border-top: 1px solid #eee;
        }
        
        <?php echo defined('CUSTOM_CSS') ? CUSTOM_CSS : ''; ?>
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <?php if (defined('LOGO') && file_exists(LOGO)): ?>
                    <img src="<?php echo LOGO; ?>" alt="<?php echo defined('SITE_NAME') ? SITE_NAME : 'PPSR Australia'; ?> Logo">
                <?php else: ?>
                    <?php echo defined('SITE_NAME') ? SITE_NAME : 'PPSR Australia'; ?>
                <?php endif; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'home' ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'search' ? 'active' : ''; ?>" href="index.php?page=search">Search PPSR</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'contact' ? 'active' : ''; ?>" href="index.php?page=contact">Contact</a>
                    </li>
                    <?php if ($loggedIn): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $currentPage == 'dashboard' ? 'active' : ''; ?>" href="index.php?page=dashboard">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="includes/logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $currentPage == 'login' ? 'active' : ''; ?>" href="index.php?page=login">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $currentPage == 'register' ? 'active' : ''; ?>" href="index.php?page=register">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content Container -->
    <div class="container main-content">
