<?php
/**
 * Footer template for PPSR Check Australia
 */
?>
    </main>
    
    <footer>
        <div class="container">
            <div class="footer-container">
                <div class="footer-section">
                    <h3>PPSR Check Australia</h3>
                    <p>We provide quick and reliable vehicle security interest checks using the Australian Personal Property Securities Register.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Services</h3>
                    <ul class="footer-links">
                        <li><a href="/pages/services.php#vin-check">VIN Check</a></li>
                        <li><a href="/pages/services.php#vehicle-history">Vehicle History</a></li>
                        <li><a href="/pages/services.php#reports">PPSR Reports</a></li>
                        <li><a href="/pages/services.php#bulk-search">Bulk Searches</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Resources</h3>
                    <ul class="footer-links">
                        <li><a href="/pages/about.php">About PPSR</a></li>
                        <li><a href="/pages/about.php#faq">FAQs</a></li>
                        <li><a href="/pages/about.php#how-it-works">How It Works</a></li>
                        <li><a href="/pages/contact.php">Contact Us</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Legal</h3>
                    <ul class="footer-links">
                        <li><a href="/pages/about.php#terms">Terms and Conditions</a></li>
                        <li><a href="/pages/about.php#privacy">Privacy Policy</a></li>
                        <li><a href="/pages/about.php#disclaimer">Disclaimer</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> PPSR Check Australia. All rights reserved.</p>
                <p>The PPSR is operated by the Australian Financial Security Authority (AFSA). This website is not affiliated with or endorsed by the Australian government.</p>
            </div>
        </div>
    </footer>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Stripe.js (Only load on payment pages) -->
    <?php if (strpos($_SERVER['REQUEST_URI'], 'payment') !== false || strpos($_SERVER['REQUEST_URI'], 'search_results') !== false): ?>
    <script src="https://js.stripe.com/v3/"></script>
    <?php endif; ?>
    
    <?php if (strpos($_SERVER['REQUEST_URI'], 'admin') !== false): ?>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap5.min.js"></script>
    <?php endif; ?>
    
    <!-- Custom JS -->
    <script src="/assets/js/main.js"></script>
</body>
</html>
