<?php
/**
 * Admin Settings Page
 * 
 * This file contains the admin settings page for the PPSR website.
 * It allows administrators to configure site settings.
 */

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: index.php');
    exit;
}

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    require_once 'includes/config.php';
    global $conn;
    
    $siteName = isset($_POST['site_name']) ? $_POST['site_name'] : '';
    $siteDescription = isset($_POST['site_description']) ? $_POST['site_description'] : '';
    $adminEmail = isset($_POST['admin_email']) ? $_POST['admin_email'] : '';
    $searchFee = isset($_POST['search_fee']) ? (float)$_POST['search_fee'] : 0;
    
    $primaryColor = isset($_POST['primary_color']) ? $_POST['primary_color'] : '#0056b3';
    $secondaryColor = isset($_POST['secondary_color']) ? $_POST['secondary_color'] : '#6c757d';
    $backgroundColor = isset($_POST['background_color']) ? $_POST['background_color'] : '#f8f9fa';
    $textColor = isset($_POST['text_color']) ? $_POST['text_color'] : '#212529';
    $customCSS = isset($_POST['custom_css']) ? $_POST['custom_css'] : '';
    
    $settings = [
        'SITE_NAME' => $siteName,
        'SITE_DESCRIPTION' => $siteDescription,
        'ADMIN_EMAIL' => $adminEmail,
        'SEARCH_FEE' => $searchFee,
        'PRIMARY_COLOR' => $primaryColor,
        'SECONDARY_COLOR' => $secondaryColor,
        'BACKGROUND_COLOR' => $backgroundColor,
        'TEXT_COLOR' => $textColor,
        'CUSTOM_CSS' => $customCSS
    ];
    
    $updateSuccess = true;
    
    foreach ($settings as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO settings (setting_key, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = ?");
        if ($stmt) {
            $stmt->bind_param("sss", $key, $value, $value);
            if (!$stmt->execute()) {
                $updateSuccess = false;
                $errorMessage = "Error updating setting: " . $conn->error;
                break;
            }
        } else {
            $updateSuccess = false;
            $errorMessage = "Error preparing statement: " . $conn->error;
            break;
        }
    }
    
    if ($updateSuccess) {
        $successMessage = 'Settings updated successfully.';
    }
}

function getSetting($key, $default = '') {
    require_once 'includes/config.php';
    global $conn;
    
    try {
        $stmt = $conn->prepare("SELECT value FROM settings WHERE setting_key = ?");
        if ($stmt) {
            $stmt->bind_param("s", $key);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                return $row['value'];
            }
        }
    } catch (Exception $e) {
        error_log("Error in getSetting function: " . $e->getMessage());
    }
    
    return $default;
}
?>

<div class="container-fluid py-4">
    <h1 class="h2 mb-4 text-primary">Admin Panel</h1>
    
    <!-- Admin Navigation Tabs -->
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link <?php echo !isset($_GET['tab']) || $_GET['tab'] === 'dashboard' ? 'active' : ''; ?>" href="index.php?page=admin&tab=dashboard">Dashboard</a>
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
            <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] === 'settings' ? 'active bg-primary text-white' : ''; ?>" href="index.php?page=admin&tab=settings">Settings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] === 'xml_manager' ? 'active' : ''; ?>" href="index.php?page=admin&tab=xml_manager">XML Manager</a>
        </li>
    </ul>
    
    <!-- Settings Form -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h3 mb-4 text-primary">System Settings</h2>
            
            <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $successMessage; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errorMessage)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $errorMessage; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <form method="post" action="" enctype="multipart/form-data">
                <!-- General Settings -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h3 class="h5 mb-0">General Settings</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="site_name" class="form-label">Site Name</label>
                            <input type="text" class="form-control" id="site_name" name="site_name" value="<?php echo htmlspecialchars(getSetting('SITE_NAME', 'PPSR Australia')); ?>">
                            <div class="form-text">The name of the website</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="site_description" class="form-label">Site Description</label>
                            <textarea class="form-control" id="site_description" name="site_description" rows="3"><?php echo htmlspecialchars(getSetting('SITE_DESCRIPTION', 'Personal Property Securities Register Search')); ?></textarea>
                            <div class="form-text">A brief description of the website</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="admin_email" class="form-label">Admin Email</label>
                            <input type="email" class="form-control" id="admin_email" name="admin_email" value="<?php echo htmlspecialchars(getSetting('ADMIN_EMAIL', 'admin@example.com')); ?>">
                            <div class="form-text">The email address for admin notifications</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="search_fee" class="form-label">Search Fee (AUD)</label>
                            <input type="number" class="form-control" id="search_fee" name="search_fee" step="0.01" value="<?php echo htmlspecialchars(getSetting('SEARCH_FEE', '25.00')); ?>">
                            <div class="form-text">The fee charged for each PPSR search</div>
                        </div>
                    </div>
                </div>
                
                <!-- Appearance Settings -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h3 class="h5 mb-0">Appearance Settings</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="primary_color" class="form-label">Primary Color</label>
                            <input type="color" class="form-control form-control-color" id="primary_color" name="primary_color" value="<?php echo htmlspecialchars(getSetting('PRIMARY_COLOR', '#0056b3')); ?>">
                            <div class="form-text">Primary color for buttons and highlights</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="secondary_color" class="form-label">Secondary Color</label>
                            <input type="color" class="form-control form-control-color" id="secondary_color" name="secondary_color" value="<?php echo htmlspecialchars(getSetting('SECONDARY_COLOR', '#6c757d')); ?>">
                            <div class="form-text">Secondary color for accents and less prominent elements</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="background_color" class="form-label">Background Color</label>
                            <input type="color" class="form-control form-control-color" id="background_color" name="background_color" value="<?php echo htmlspecialchars(getSetting('BACKGROUND_COLOR', '#f8f9fa')); ?>">
                            <div class="form-text">Background color for the website</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="text_color" class="form-label">Text Color</label>
                            <input type="color" class="form-control form-control-color" id="text_color" name="text_color" value="<?php echo htmlspecialchars(getSetting('TEXT_COLOR', '#212529')); ?>">
                            <div class="form-text">Main text color</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="custom_css" class="form-label">Custom CSS</label>
                            <textarea class="form-control font-monospace" id="custom_css" name="custom_css" rows="6"><?php echo htmlspecialchars(getSetting('CUSTOM_CSS', '')); ?></textarea>
                            <div class="form-text">Add custom CSS to customize your website appearance</div>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" name="save_settings" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>
