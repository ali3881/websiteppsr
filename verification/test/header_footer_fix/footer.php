<?php
/**
 * Footer Template
 * 
 * This file contains the footer template for the PPSR website.
 * It includes the footer content, copyright information, and JavaScript files.
 */
?>
    </div><!-- End of main-content container -->
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h4><?php echo defined('SITE_NAME') ? SITE_NAME : 'PPSR Australia'; ?></h4>
                    <p><?php echo defined('SITE_DESCRIPTION') ? SITE_DESCRIPTION : 'Australian Personal Property Securities Register Search Service'; ?></p>
                    <p><i class="fas fa-envelope me-2"></i> <?php echo defined('ADMIN_EMAIL') ? ADMIN_EMAIL : 'admin@example.com'; ?></p>
                </div>
                
                <div class="col-md-4">
                    <h4>Quick Links</h4>
                    <ul class="list-unstyled">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="index.php?page=search">Search PPSR</a></li>
                        <li><a href="index.php?page=contact">Contact Us</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="index.php?page=dashboard">Dashboard</a></li>
                            <li><a href="includes/logout.php">Logout</a></li>
                        <?php else: ?>
                            <li><a href="index.php?page=login">Login</a></li>
                            <li><a href="index.php?page=register">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="col-md-4">
                    <h4>About PPSR</h4>
                    <p>The Personal Property Securities Register (PPSR) is the single, national online database of security interests in personal property in Australia.</p>
                    <p>Our service provides easy access to PPSR information for vehicle searches.</p>
                </div>
            </div>
            
            <hr>
            
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; <?php echo date('Y'); ?> <?php echo defined('SITE_NAME') ? SITE_NAME : 'PPSR Australia'; ?>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>
                        <a href="index.php?page=privacy">Privacy Policy</a> | 
                        <a href="index.php?page=terms">Terms of Service</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>
