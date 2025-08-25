<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>PPSR - Security Check</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- ✅ Correct SEO meta tags -->
    <meta name="keywords" content="PPSR check, PPSR certificate online, PPSR report Australia, vehicle history check, used car PPSR check, VIN check Australia, PPSR search, car finance check, written-off vehicle check, stolen vehicle check, buy used car safely, vehicle history report, PPSR online service, PPSR registration check, vehicle compliance check, instant PPSR certificate, check PPSR online, Australian vehicle check, PPSR car report">
    <meta name="description" content="Get an instant PPSR certificate online to check if a used car has finance owing, is written off, or stolen. Buy with confidence using a trusted vehicle report.">

    <!-- (Optional) Favicon – use your new check-only files if uploaded to site root -->
    <!--
    <link rel="icon" type="image/x-icon" href="/favicon-check-final.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-check-final-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon-check-final-180x180.png">
    -->

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="web_assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="web_assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="web_assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="web_assets/css/style.css" rel="stylesheet">

    <style>
        /* Highlight the active menu item */
        .navbar .nav-link.active {
            color: red !important;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar sticky-top px-0 px-lg-4 py-2 py-lg-0">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <!-- ✅ Home goes to site root (no /home in URL) -->
                <a href="/" class="" style="padding: 0px!important;">
                    <img src="files/PPSR_logo.png" alt="Logo" style="width: 100px;">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>

                <?php
                // ✅ Detect current page for 'active' class
                $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
                $path = trim($path, '/');                    // e.g. "", "about", "service"
                $segments = $path === '' ? [] : explode('/', $path);
                $current = $segments ? end($segments) : 'home';

                // treat root and index as home
                if ($current === '' || $current === '/' || $current === 'index.php') {
                    $current = 'home';
                }

                function is_active($slug, $current) {
                    return $slug === $current ? 'active' : '';
                }
                ?>

                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav mx-auto py-0">
                        <a href="/"        class="nav-item nav-link <?= is_active('home', $current) ?>">Home</a>
                        <a href="about"    class="nav-item nav-link <?= is_active('about', $current) ?>">About Us</a>
                        <a href="service"  class="nav-item nav-link <?= is_active('service', $current) ?>">Our Services</a>
                        <a href="contact"  class="nav-item nav-link <?= is_active('contact', $current) ?>">Contact Us</a>
                    </div>

                    &nbsp;&nbsp;
                    <?php if (isset($_SESSION['id']) && !empty($_SESSION['id'])): ?>
                        <?php
                        $fullName = trim($_SESSION['signup_clnt_name'] ?? '');
                        $parts = $fullName ? explode(' ', $fullName) : ['U','S'];
                        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                        ?>
                        <div class="dropdown">
                            <button class="btn btn-success rounded-circle p-2 d-flex align-items-center justify-content-center"
                                    type="button"
                                    id="loggedInDropdown"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    style="width: 40px; height: 40px;"
                                    title="<?= htmlspecialchars($fullName) ?>">
                                <?= $initials ?>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="loggedInDropdown">
                                <li><a class="dropdown-item" href="?logout=1">Log Out</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="dropdown">
                            <button class="btn btn-warning dropdown-toggle rounded-pill py-2 px-4" type="button" id="dropdownMenuButtonsignup" data-bs-toggle="dropdown" aria-expanded="false">
                                Sign In
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButtonsignup">
                                <li><a class="dropdown-item" href="signup">Sign Up</a></li>
                                <li><a class="dropdown-item" href="login">Log In</a></li>
                            </ul>
                        </div>

                        <?php
                        // Optional: clear placeholder session values
                        $_SESSION['user_loginName'] = '';
                        $_SESSION['user_email'] = '';
                        $_SESSION['signup_clnt_name'] = '';
                        $_SESSION['user_type'] = '';
                        ?>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar & Hero End -->

<?php
// Logout handler
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    $_SESSION['user_loginName'] = '';
    $_SESSION['user_email'] = '';
    $_SESSION['id'] = '';
    $_SESSION['signup_clnt_name'] = '';
    $_SESSION['user_type'] = '';
    session_unset();
    session_destroy();

    // Reload current page without query string
    $baseURL = strtok($_SERVER['REQUEST_URI'], '?');
    header("Location: $baseURL");
    exit;
}
?>
