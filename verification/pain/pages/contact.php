<?php
/**
 * Contact page for PPSR Check Australia
 */

// Set page title
$pageTitle = 'Contact Us | PPSR Check Australia';
$metaDescription = 'Get in touch with PPSR Check Australia for any questions about our PPSR vehicle check services or customer support';

// Initialize variables
$name = '';
$email = '';
$phone = '';
$message = '';
$inquiry = '';
$errors = [];
$success = false;

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $inquiry = isset($_POST['inquiry']) ? trim($_POST['inquiry']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Validate form data
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    // If no errors, process the form
    if (empty($errors)) {
        // Get admin email from settings
        $adminEmail = getSettings($db, 'admin_email');
        
        // Prepare email
        $subject = "PPSR Check Contact Form: $inquiry";
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: $name <$email>" . "\r\n";
        
        $emailContent = "
        <html>
        <head>
            <title>Contact Form Submission</title>
        </head>
        <body>
            <h2>Contact Form Submission</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Inquiry Type:</strong> $inquiry</p>
            <p><strong>Message:</strong></p>
            <p>" . nl2br(htmlspecialchars($message)) . "</p>
        </body>
        </html>
        ";
        
        // Send email
        if (mail($adminEmail, $subject, $emailContent, $headers)) {
            $success = true;
            
            // Clear form data
            $name = '';
            $email = '';
            $phone = '';
            $message = '';
            $inquiry = '';
        } else {
            $errors[] = 'Failed to send message. Please try again later.';
        }
    }
}

// If inquiry type is passed in URL, pre-select it
if (isset($_GET['inquiry']) && empty($inquiry)) {
    $inquiry = $_GET['inquiry'];
}
?>

<!-- Page Header -->
<div class="page-header" style="background-color: #f8f9fa; padding: 50px 0;">
    <div class="container">
        <h1>Contact Us</h1>
        <p class="lead">Get in touch with our team for any questions or assistance</p>
    </div>
</div>

<!-- Contact Section -->
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <h4>Thank You!</h4>
                        <p>Your message has been sent successfully. We'll get back to you as soon as possible.</p>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <h4>Please Fix The Following Errors:</h4>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title">Send Us a Message</h2>
                        
                        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                            <div class="mb-3">
                                <label for="name" class="form-label">Your Name *</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="inquiry" class="form-label">Inquiry Type</label>
                                <select class="form-select" id="inquiry" name="inquiry">
                                    <option value="General Inquiry" <?php echo $inquiry === 'General Inquiry' ? 'selected' : ''; ?>>General Inquiry</option>
                                    <option value="Technical Support" <?php echo $inquiry === 'Technical Support' ? 'selected' : ''; ?>>Technical Support</option>
                                    <option value="Billing Question" <?php echo $inquiry === 'Billing Question' ? 'selected' : ''; ?>>Billing Question</option>
                                    <option value="Report Issue" <?php echo $inquiry === 'Report Issue' ? 'selected' : ''; ?>>Report Issue</option>
                                    <option value="Bulk Searches" <?php echo $inquiry === 'bulk' || $inquiry === 'Bulk Searches' ? 'selected' : ''; ?>>Bulk Searches</option>
                                    <option value="Business Account" <?php echo $inquiry === 'Business Account' ? 'selected' : ''; ?>>Business Account</option>
                                    <option value="Other" <?php echo $inquiry === 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Your Message *</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($message); ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="card-title">Contact Information</h3>
                        
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <div class="d-flex">
                                    <div style="width: 30px; text-align: center;">
                                        <i class="fas fa-envelope text-primary"></i>
                                    </div>
                                    <div>
                                        <strong>Email:</strong><br>
                                        <a href="mailto:support@ppsrcheck.com.au">support@ppsrcheck.com.au</a>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex">
                                    <div style="width: 30px; text-align: center;">
                                        <i class="fas fa-phone text-primary"></i>
                                    </div>
                                    <div>
                                        <strong>Phone:</strong><br>
                                        <a href="tel:1800123456">1800 123 456</a><br>
                                        <small class="text-muted">Monday-Friday, 9am-5pm AEST</small>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex">
                                    <div style="width: 30px; text-align: center;">
                                        <i class="fas fa-map-marker-alt text-primary"></i>
                                    </div>
                                    <div>
                                        <strong>Office:</strong><br>
                                        123 Business Street<br>
                                        Sydney, NSW 2000<br>
                                        Australia
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Business Hours</h3>
                        
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <strong>Monday - Friday:</strong> 9:00 AM - 5:00 PM AEST
                            </li>
                            <li class="mb-2">
                                <strong>Saturday:</strong> 10:00 AM - 2:00 PM AEST
                            </li>
                            <li class="mb-2">
                                <strong>Sunday:</strong> Closed
                            </li>
                        </ul>
                        
                        <p class="mt-3 text-muted">
                            <small>Our website is available 24/7 for performing PPSR checks. Customer support responses may be delayed outside business hours.</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <p class="section-subtitle">Find quick answers to common questions</p>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">How long does it take to get a PPSR report?</h5>
                        <p class="card-text">Our PPSR reports are typically generated instantly after payment is processed. You can view the report online immediately and download PDF copies.</p>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Can I access my previous reports?</h5>
                        <p class="card-text">Yes, all your past reports are stored in your account dashboard. You can access them anytime by logging into your account.</p>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">What payment methods do you accept?</h5>
                        <p class="card-text">We accept all major credit cards through our secure Stripe payment gateway.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Is my personal information secure?</h5>
                        <p class="card-text">Yes, we use industry-standard encryption to protect your personal information and payment details. We comply with all Australian privacy regulations.</p>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">What if I have an issue with my report?</h5>
                        <p class="card-text">Please contact our support team through this form or by email. We'll assist you as quickly as possible.</p>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Do you offer bulk pricing for businesses?</h5>
                        <p class="card-text">Yes, we offer special rates for businesses that need to perform multiple PPSR checks. Please contact us for custom pricing.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section" style="background-color: #003366; color: white;">
    <div class="container text-center">
        <h2>Ready to Check a Vehicle?</h2>
        <p class="mb-4">Protect yourself from financial risk when buying a vehicle. Start a PPSR check now.</p>
        <a href="/pages/search.php" class="btn btn-accent btn-lg">Start Your Search</a>
    </div>
</section>
