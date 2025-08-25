<?php
/**
 * Contact Page
 * 
 * This file handles the contact form functionality for the PPSR website.
 * It includes the contact form and processes contact form submissions.
 */

// Include functions.php which contains the getSettingValue() function
if (file_exists(__DIR__ . '/functions.php')) {
    require_once __DIR__ . '/functions.php';
} elseif (file_exists(__DIR__ . '/../includes/functions.php')) {
    require_once __DIR__ . '/../includes/functions.php';
} elseif (file_exists('includes/functions.php')) {
    require_once 'includes/functions.php';
}

// Fallback implementation of getSettingValue() if functions.php is not found
if (!function_exists('getSettingValue')) {
    function getSettingValue($key, $default = '') {
        global $conn;
        $value = $default;
        
        try {
            $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
            if ($stmt) {
                $stmt->bind_param("s", $key);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $value = $row['setting_value'];
                    return $value;
                }
            }
        } catch (Exception $e) {
            error_log("Error getting setting with setting_key: " . $e->getMessage());
        }
        
        try {
            $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_name = ?");
            if ($stmt) {
                $stmt->bind_param("s", $key);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $value = $row['setting_value'];
                    return $value;
                }
            }
        } catch (Exception $e) {
            error_log("Error getting setting with setting_name: " . $e->getMessage());
        }
        
        $constantName = strtoupper($key);
        if (defined($constantName)) {
            $value = constant($constantName);
        }
        
        return $value;
    }
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('sanitizeInput')) {
    function sanitizeInput($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['subject']) && isset($_POST['message'])) {
        $name = sanitizeInput($_POST['name']);
        $email = sanitizeInput($_POST['email']);
        $subject = sanitizeInput($_POST['subject']);
        $message = sanitizeInput($_POST['message']);
        
        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            $error = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } else {
            $adminEmail = getSettingValue('admin_email', 'admin@example.com');
            
            $headers = "From: $name <$email>" . "\\r\\n";
            $headers .= "Reply-To: $email" . "\\r\\n";
            $headers .= "MIME-Version: 1.0" . "\\r\\n";
            $headers .= "Content-type: text/html; charset=UTF-8" . "\\r\\n";
            
            $emailContent = "<p><strong>Name:</strong> $name</p>";
            $emailContent .= "<p><strong>Email:</strong> $email</p>";
            $emailContent .= "<p><strong>Subject:</strong> $subject</p>";
            $emailContent .= "<p><strong>Message:</strong></p><p>" . nl2br($message) . "</p>";
            
            if (mail($adminEmail, "Contact Form: $subject", $emailContent, $headers)) {
                $success = 'Your message has been sent successfully. We will get back to you soon.';
            } else {
                $error = 'Failed to send message. Please try again later.';
            }
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}

$contactEmail = getSettingValue('contact_email', 'info@ppsraustralia.com.au');
$contactPhone = getSettingValue('contact_phone', '+61 2 1234 5678');
$contactAddress = getSettingValue('contact_address', '123 Business Street, Sydney NSW 2000, Australia');
$businessHoursWeekday = getSettingValue('business_hours_weekday', 'Monday - Friday: 9:00 AM - 5:00 PM');
$businessHoursWeekend = getSettingValue('business_hours_weekend', 'Saturday - Sunday: Closed');
?>

<div class="container my-4">
    <h1 class="mb-4">Contact Us</h1>
    
    <div class="row">
        <div class="col-md-6">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <div class="card shadow">
                <div class="card-body p-4">
                    <h2 class="card-title mb-4">Send us a message</h2>
                    
                    <form method="post" action="" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback">
                                Please enter your name.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Your Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback">
                                Please enter a valid email address.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                            <div class="invalid-feedback">
                                Please enter a subject.
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            <div class="invalid-feedback">
                                Please enter your message.
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mt-4 mt-md-0">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h2 class="card-title mb-4">Contact Information</h2>
                    
                    <p><i class="fas fa-envelope me-2"></i> <strong>Email:</strong> <?php echo $contactEmail; ?></p>
                    <p><i class="fas fa-phone me-2"></i> <strong>Phone:</strong> <?php echo $contactPhone; ?></p>
                    <p><i class="fas fa-map-marker-alt me-2"></i> <strong>Address:</strong> <?php echo $contactAddress; ?></p>
                    
                    <h3 class="h5 mt-4 mb-3">Business Hours</h3>
                    <p><i class="fas fa-clock me-2"></i> <?php echo $businessHoursWeekday; ?></p>
                    <p><i class="fas fa-clock me-2"></i> <?php echo $businessHoursWeekend; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>