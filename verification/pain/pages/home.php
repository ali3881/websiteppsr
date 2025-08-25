<?php
/**
 * Home page template for PPSR Check Australia
 */
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Check Vehicle Security Interests with PPSR Check Australia</h1>
            <p>Verify if a vehicle has money owing on it before you buy. Fast, reliable searches direct from the Australian Personal Property Securities Register.</p>
            <div class="hero-buttons">
                <a href="/pages/search.php" class="btn btn-accent">Start Your Search</a>
                <a href="/pages/about.php" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section features">
    <div class="container">
        <h2 class="section-title">Why Choose PPSR Check Australia?</h2>
        <p class="section-subtitle">We provide comprehensive vehicle checks to protect your purchase</p>
        
        <div class="features-container">
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="feature-title">Instant Search Results</h3>
                <p>Search the official PPSR database and get results instantly. Our system connects directly to the Australian government's register.</p>
            </div>
            
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3 class="feature-title">Detailed Reports</h3>
                <p>Receive comprehensive reports in both PDF and HTML formats, showing all security interests registered against the vehicle.</p>
            </div>
            
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">Secure & Trusted</h3>
                <p>All your data is encrypted and secured. We comply with Australian data privacy regulations to keep your information safe.</p>
            </div>
            
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3 class="feature-title">Secure Payment</h3>
                <p>Easy and secure payment processing with our Stripe integration. Pay only when you need to search.</p>
            </div>
            
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-history"></i>
                </div>
                <h3 class="feature-title">Search History</h3>
                <p>Access your previous searches and reports anytime through your personal dashboard.</p>
            </div>
            
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="feature-title">Customer Support</h3>
                <p>Our customer service team is ready to assist you with any questions about your PPSR check.</p>
            </div>
        </div>
    </div>
</section>

<!-- Quick Search Section -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Quick VIN Search</h2>
        <p class="section-subtitle">Enter your Vehicle Identification Number to get started</p>
        
        <div class="search-form">
            <form id="quick-search-form" action="/pages/search.php" method="get">
                <div class="form-group">
                    <label for="quick-vin">Vehicle Identification Number (VIN)</label>
                    <input type="text" id="quick-vin" name="vin" placeholder="e.g. WVWZZZ1JZXW000001" maxlength="17" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Check Now</button>
            </form>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="section">
    <div class="container">
        <h2 class="section-title">How It Works</h2>
        <p class="section-subtitle">A simple process to check if a vehicle has any money owing on it</p>
        
        <div class="row">
            <div class="col-md-3 text-center">
                <div class="step-icon">
                    <span class="fa-stack fa-2x">
                        <i class="fas fa-circle fa-stack-2x" style="color: #003366;"></i>
                        <i class="fas fa-search fa-stack-1x fa-inverse"></i>
                    </span>
                </div>
                <h3>1. Enter VIN</h3>
                <p>Enter the 17-character Vehicle Identification Number (VIN) of the vehicle you want to check.</p>
            </div>
            
            <div class="col-md-3 text-center">
                <div class="step-icon">
                    <span class="fa-stack fa-2x">
                        <i class="fas fa-circle fa-stack-2x" style="color: #003366;"></i>
                        <i class="fas fa-credit-card fa-stack-1x fa-inverse"></i>
                    </span>
                </div>
                <h3>2. Make Payment</h3>
                <p>Make a secure payment to access the PPSR database. We use Stripe for safe payment processing.</p>
            </div>
            
            <div class="col-md-3 text-center">
                <div class="step-icon">
                    <span class="fa-stack fa-2x">
                        <i class="fas fa-circle fa-stack-2x" style="color: #003366;"></i>
                        <i class="fas fa-database fa-stack-1x fa-inverse"></i>
                    </span>
                </div>
                <h3>3. Search Database</h3>
                <p>Our system searches the official PPSR database to check for any security interests.</p>
            </div>
            
            <div class="col-md-3 text-center">
                <div class="step-icon">
                    <span class="fa-stack fa-2x">
                        <i class="fas fa-circle fa-stack-2x" style="color: #003366;"></i>
                        <i class="fas fa-file-alt fa-stack-1x fa-inverse"></i>
                    </span>
                </div>
                <h3>4. Get Report</h3>
                <p>View your results instantly and download a detailed PDF report for your records.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">What Our Customers Say</h2>
        <p class="section-subtitle">Thousands of customers trust PPSR Check Australia each month</p>
        
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"PPSR Check Australia saved me from buying a car with money owing on it. The report was detailed and easy to understand. Highly recommended!"</p>
                        <div class="d-flex align-items-center">
                            <div class="ms-3">
                                <h5 class="mb-0">Michael Thomson</h5>
                                <small class="text-muted">Sydney, NSW</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"Fast, reliable and efficient service. I got my report within minutes and it gave me peace of mind when purchasing my new car."</p>
                        <div class="d-flex align-items-center">
                            <div class="ms-3">
                                <h5 class="mb-0">Sarah Johnson</h5>
                                <small class="text-muted">Melbourne, VIC</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half-alt text-warning"></i>
                        </div>
                        <p class="card-text">"As a car dealer, I use PPSR Check Australia for all my vehicle purchases. Their service is reliable and their customer support is excellent."</p>
                        <div class="d-flex align-items-center">
                            <div class="ms-3">
                                <h5 class="mb-0">David Williams</h5>
                                <small class="text-muted">Brisbane, QLD</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section" style="background-color: #003366; color: white;">
    <div class="container text-center">
        <h2>Ready to Check Your Vehicle?</h2>
        <p class="mb-4">Protect yourself from financial risk when buying a vehicle. Start a PPSR check now.</p>
        <a href="/pages/search.php" class="btn btn-accent btn-lg">Start Your Search</a>
    </div>
</section>
