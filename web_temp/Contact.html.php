<?php
// Start session and initialize variables

$messageSent = false;
$errorMsg = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $subject = $_POST['subject'] ?? 'General Inquiry';
    $message = $_POST['message'] ?? '';
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        $errorMsg = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Please enter a valid email address.";
    } else {
        // Prepare email content
        $to = "info@ppsrsecuritycheck.com.au";
        $email_subject = "New Contact Form Submission: " . htmlspecialchars($subject);
        $email_body = "You have received a new message from your website contact form.\n\n".
        "Name: ".htmlspecialchars($name)."\n".
        "Email: ".htmlspecialchars($email)."\n".
        "Phone: ".htmlspecialchars($phone)."\n\n".
        "Subject: ".htmlspecialchars($subject)."\n\n".
        "Message:\n".htmlspecialchars($message);
        
        $headers = "From: ".htmlspecialchars($email)."\r\n".
        "Reply-To: ".htmlspecialchars($email)."\r\n".
        "X-Mailer: PHP/".phpversion();
        
        // Send email
        if (mail($to, $email_subject, $email_body, $headers)) {
            $messageSent = true;
            $_SESSION['form_submitted'] = true;
            header("Location: thankyou");
            exit();
        } else {
            $errorMsg = "Oops! Something went wrong. Please try again later.";
        }
    }
}
?>


<!-- Header Start -->
<div class="container-fluid bg-breadcrumb" style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('web_assets/img/ppsr-contact-banner.jpg');">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Contact Us</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="home">Home</a></li>
            <li class="breadcrumb-item active text-primary">Contact Us</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Contact Start -->
<div class="container-fluid contact py-5 bg-light">
    <div class="container py-5">
        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger text-center mx-auto mb-4 wow fadeInUp" style="max-width: 800px;">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo htmlspecialchars($errorMsg); ?>
            </div>
        <?php endif; ?>
        
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize text-primary mb-3">Get In Touch</h1>
            <p class="mb-0 lead">Have questions about PPSR Security check or need assistance with your vehicle report? Our team is ready to help you make informed purchasing decisions.</p>
        </div>
        
        <div class="row g-5">
            <!-- Your existing contact information boxes -->
            <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                <div class="row g-5">
                    <!-- Address -->
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="contact-add-item p-4 h-100 bg-white shadow-sm">
                            <div class="contact-icon mb-4 text-primary">
                                <i class="fas fa-map-marker-alt fa-2x"></i>
                            </div>
                            <div>
                                <h4>Head Office</h4>
                                <p class="mb-0">Level 5, 100 Arthur Street<br>North Sydney, NSW 2060</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="contact-add-item p-4 h-100 bg-white shadow-sm">
                            <div class="contact-icon mb-4 text-primary">
                                <i class="fas fa-envelope fa-2x"></i>
                            </div>
                            <div>
                                <h4>Email Us</h4>
                                <p class="mb-0"><br>info@ppsrsecuritycheck.com.au</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Phone -->
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="contact-add-item p-4 h-100 bg-white shadow-sm">
                            <div class="contact-icon mb-4 text-primary">
                                <i class="fa fa-phone-alt fa-2x"></i>
                            </div>
                            <div>
                                <h4>Call Us</h4>
                                <p class="mb-0">1300 779 523 (Toll Free)<br>Mon-Fri: 8:30am - 5:30pm AEST</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Support -->
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="contact-add-item p-4 h-100 bg-white shadow-sm">
                            <div class="contact-icon mb-4 text-primary">
                                <i class="fas fa-headset fa-2x"></i>
                            </div>
                            <div>
                                <h4>Online Support</h4>
                                <p class="mb-0">Live Chat Available<br>24/7 Report Access</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="col-xl-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-white p-5 rounded shadow-sm">
                    <h4 class="text-primary mb-4">Send Your Inquiry</h4>
                    <form id="contactForm" method="POST" action="">
                        <div class="row g-4">
                            <div class="col-lg-12 col-xl-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-xl-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                    <label for="email">Your Email</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-xl-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                                    <label for="phone">Phone Number</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-xl-6">
                                <div class="form-floating">
                                    <select class="form-select" id="subject" name="subject">
                                        <option value="general" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'general') ? 'selected' : ''; ?>>General Inquiry</option>
                                        <option value="report" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'report') ? 'selected' : ''; ?>>Report Question</option>
                                        <option value="technical" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'technical') ? 'selected' : ''; ?>>Technical Support</option>
                                        <option value="business" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'business') ? 'selected' : ''; ?>>Business Enquiry</option>
                                    </select>
                                    <label for="subject">Subject</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Your message" id="message" name="message" style="height: 120px" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                                    <label for="message">Your Message</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">
                                    <i class="fas fa-paper-plane me-2"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            

            <!-- Social Media -->
            <div class="col-12 col-xl-1 wow fadeInUp" data-wow-delay="0.3s">
                <div class="d-flex flex-xl-column align-items-center justify-content-center">
                    <a class="btn btn-xl-square btn-primary rounded-circle mb-0 mb-xl-4 me-4 me-xl-0" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-xl-square btn-primary rounded-circle mb-0 mb-xl-4 me-4 me-xl-0" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-xl-square btn-primary rounded-circle mb-0 mb-xl-4 me-4 me-xl-0" href="#"><i class="fab fa-instagram"></i></a>
                    <a class="btn btn-xl-square btn-primary rounded-circle mb-0 mb-xl-0 me-0 me-xl-0" href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <!-- FAQ Section -->
            <div class="col-12 col-xl-5 wow fadeInUp" data-wow-delay="0.1s">
                <div class="p-5 bg-white rounded shadow-sm">
                    <h4 class="text-primary mb-4">Frequently Asked Questions</h4>
                    
                    <div class="accordion" id="faqAccordion">
                        <!-- FAQ Item 1 -->
                        <div class="accordion-item border-0 mb-3">
                            <h5 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    What information does a PPSR check provide?
                                </button>
                            </h5>
                            <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    A PPSR check reveals if there's money owing on a vehicle, if it's been written off, or if it's been reported as stolen. This helps protect you from buying a problematic vehicle.
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 2 -->
                        <div class="accordion-item border-0 mb-3">
                            <h5 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    How long does a PPSR report take?
                                </button>
                            </h5>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Reports are generated instantly after payment. You'll receive your certificate via email immediately, available for download in PDF format.
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 3 -->
                        <div class="accordion-item border-0">
                            <h5 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    Is my payment information secure?
                                </button>
                            </h5>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we use bank-grade 256-bit SSL encryption for all transactions. We don't store your payment details after processing.
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
            <!-- Rest of your content (Social Media, FAQ, etc.) -->
            <!-- ... -->
            
        </div>
    </div>
</div>
<!-- Contact End -->

