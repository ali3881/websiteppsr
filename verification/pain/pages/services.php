<?php
/**
 * Services page template for PPSR Check Australia
 */

// Set page title
$pageTitle = 'Our Services | PPSR Check Australia';
$metaDescription = 'Explore our range of PPSR check services including VIN searches, detailed reports, and vehicle history checks';
?>

<!-- Page Header -->
<div class="page-header" style="background-color: #f8f9fa; padding: 50px 0;">
    <div class="container">
        <h1>Our PPSR Check Services</h1>
        <p class="lead">Comprehensive vehicle check services to protect your purchase</p>
    </div>
</div>

<!-- Main Services Section -->
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 id="vin-check" class="card-title">VIN Check</h2>
                        <p class="card-text">Our standard VIN check searches the Australian Personal Property Securities Register to verify if a vehicle has any money owing on it or other financial encumbrances.</p>
                        
                        <h5 class="mt-4">What's Included:</h5>
                        <ul>
                            <li>Security interest check</li>
                            <li>Vehicle identification details</li>
                            <li>Registration information</li>
                            <li>Secured party details</li>
                            <li>PDF and HTML report formats</li>
                        </ul>
                        
                        <h5 class="mt-4">Price:</h5>
                        <p class="h3 text-primary">$25.00 AUD</p>
                        
                        <div class="mt-4">
                            <a href="/pages/search.php" class="btn btn-primary">Start a VIN Check</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 id="vehicle-history" class="card-title">Vehicle History Check</h2>
                        <p class="card-text">Our comprehensive vehicle history check includes all the information from our standard VIN check plus additional historical data about the vehicle.</p>
                        
                        <h5 class="mt-4">What's Included:</h5>
                        <ul>
                            <li>Everything in the standard VIN check</li>
                            <li>Vehicle ownership history</li>
                            <li>Registration history</li>
                            <li>Odometer readings</li>
                            <li>Import status (if applicable)</li>
                            <li>Written-off status</li>
                        </ul>
                        
                        <h5 class="mt-4">Price:</h5>
                        <p class="h3 text-primary">$39.95 AUD</p>
                        
                        <div class="mt-4">
                            <a href="/pages/search.php?type=history" class="btn btn-primary">Start a History Check</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 id="reports" class="card-title">PPSR Reports</h2>
                        <p class="card-text">Our PPSR reports provide clear, easy-to-understand information about a vehicle's financial status. All reports are available in both PDF and HTML formats.</p>
                        
                        <h5 class="mt-4">Features:</h5>
                        <ul>
                            <li>Official PPSR certificate</li>
                            <li>Detailed explanation of findings</li>
                            <li>Vehicle specifications</li>
                            <li>Security interest details</li>
                            <li>Recommendations based on findings</li>
                            <li>Printer-friendly format</li>
                        </ul>
                        
                        <div class="mt-4">
                            <a href="/pages/search.php" class="btn btn-primary">Get a PPSR Report</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 id="bulk-search" class="card-title">Bulk Searches</h2>
                        <p class="card-text">For dealerships, fleet managers, and other businesses that need to perform multiple vehicle checks, we offer discounted bulk search packages.</p>
                        
                        <h5 class="mt-4">Benefits:</h5>
                        <ul>
                            <li>Volume discounts</li>
                            <li>Batch processing</li>
                            <li>Consolidated reporting</li>
                            <li>Business account features</li>
                            <li>Dedicated support</li>
                        </ul>
                        
                        <h5 class="mt-4">Pricing:</h5>
                        <p>Contact us for custom pricing based on your volume requirements.</p>
                        
                        <div class="mt-4">
                            <a href="/pages/contact.php?inquiry=bulk" class="btn btn-primary">Contact Us for Bulk Pricing</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Comparison Table -->
<section class="section" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">Service Comparison</h2>
        <p class="section-subtitle">Choose the right PPSR check service for your needs</p>
        
        <div class="table-responsive mt-5">
            <table class="table table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>Feature</th>
                        <th>Standard VIN Check</th>
                        <th>Vehicle History Check</th>
                        <th>Bulk Searches</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Security Interest Check</td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td>Vehicle Details</td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td>PDF Report</td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td>HTML Report</td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td>Vehicle History</td>
                        <td><i class="fas fa-times text-danger"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td>Odometer History</td>
                        <td><i class="fas fa-times text-danger"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td>Written-off Status</td>
                        <td><i class="fas fa-times text-danger"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td>Bulk Discounts</td>
                        <td><i class="fas fa-times text-danger"></i></td>
                        <td><i class="fas fa-times text-danger"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td>Business Account Features</td>
                        <td><i class="fas fa-times text-danger"></i></td>
                        <td><i class="fas fa-times text-danger"></i></td>
                        <td><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td>Price</td>
                        <td>$25.00</td>
                        <td>$39.95</td>
                        <td>Custom</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><a href="/pages/search.php" class="btn btn-sm btn-primary">Select</a></td>
                        <td><a href="/pages/search.php?type=history" class="btn btn-sm btn-primary">Select</a></td>
                        <td><a href="/pages/contact.php?inquiry=bulk" class="btn btn-sm btn-primary">Contact Us</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Why Choose PPSR Check Australia?</h2>
        <p class="section-subtitle">We're committed to providing the best vehicle check service in Australia</p>
        
        <div class="row mt-5">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-bolt fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title text-center">Fast Results</h4>
                        <p class="card-text">Get instant results from the PPSR database. Our system processes searches quickly so you can make informed decisions without delay.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-lock fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title text-center">Secure & Confidential</h4>
                        <p class="card-text">Your personal information and search data are encrypted and securely stored. We comply with Australian privacy regulations.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-file-alt fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title text-center">Clear Reports</h4>
                        <p class="card-text">Our reports are designed to be easy to understand, with clear explanations of findings and recommendations based on the results.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-database fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title text-center">Official PPSR Data</h4>
                        <p class="card-text">We access the official Australian government PPSR database directly, ensuring you get the most accurate and up-to-date information.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-headset fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title text-center">Customer Support</h4>
                        <p class="card-text">Our support team is available to assist you with any questions about your PPSR check or help you understand your report.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-history fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title text-center">Search History</h4>
                        <p class="card-text">Access your past searches and reports anytime through your account dashboard. No need to pay for the same search twice.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">What Our Customers Say</h2>
        <p class="section-subtitle">Trusted by thousands of Australians for vehicle checks</p>
        
        <div class="row mt-5">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"I was about to buy a second-hand Holden when I decided to do a PPSR check. The report showed there was still money owing on it! PPSR Check Australia saved me from a potentially costly mistake."</p>
                        <div class="mt-3">
                            <strong>James Wilson</strong><br>
                            <small class="text-muted">Perth, WA</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"The service was quick and easy to use. I had my report within minutes and it gave me the confidence to proceed with my vehicle purchase. The PDF report was professional and detailed."</p>
                        <div class="mt-3">
                            <strong>Lisa Chen</strong><br>
                            <small class="text-muted">Adelaide, SA</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half-alt text-warning"></i>
                        </div>
                        <p class="card-text">"As a car dealer, I use PPSR Check Australia for all my vehicle stock. The bulk search option saves me time and money. Their customer service is excellent when I need assistance."</p>
                        <div class="mt-3">
                            <strong>Robert Taylor</strong><br>
                            <small class="text-muted">Gold Coast, QLD</small>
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
