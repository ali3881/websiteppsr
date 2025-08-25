<?php
// Start session and check if form was submitted
session_start();
if (!isset($_SESSION['form_submitted'])) {
    header("Location: contact.php");
    exit();
}
unset($_SESSION['form_submitted']);
?>


<!-- Header Start -->
<div class="container-fluid bg-breadcrumb" style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('web_assets/img/ppsr-contact-banner.jpg');">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Thank You</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="home">Home</a></li>
            <li class="breadcrumb-item"><a href="contact">Contact Us</a></li>
            <li class="breadcrumb-item active text-primary">Thank You</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Thank You Message -->
<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" style="max-width: 800px;">
            <div class="alert alert-success" style="background: #d4edda; border-color: #c3e6cb; color: #155724;">
                <i class="fas fa-check-circle fa-4x mb-4 text-primary"></i>
                <h1 class="display-5 text-capitalize text-primary mb-3">Thank You!</h1>
                <p class="mb-0 lead">Your message has been sent successfully to info@ppsrsecuritycheck.com.au.</p>
                <p>We'll contact you soon.</p>
                <a href="contact" class="btn btn-primary mt-4">
                    <i class="fas fa-arrow-left me-2"></i> Back to Contact Page
                </a>
            </div>
        </div>
    </div>
</div>
