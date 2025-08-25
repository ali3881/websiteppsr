<?php
/**
 * Search page for PPSR Check Australia
 * Allows users to search by VIN
 */

// Set page title
$pageTitle = 'Vehicle Search | PPSR Check Australia';
$metaDescription = 'Search the Australian Personal Property Securities Register (PPSR) by VIN to check if a vehicle has money owing on it';

// Include authentication check
require_once '../includes/auth_check.php';

// Get VIN from URL if passed
$vin = isset($_GET['vin']) ? trim($_GET['vin']) : '';
$searchType = isset($_GET['type']) ? trim($_GET['type']) : 'standard';

// Get search price from database
$searchPrice = getSettings($db, 'search_price');
$historyPrice = 39.95; // History search price

// If standard price not found in settings, use the default
if (empty($searchPrice)) {
    $searchPrice = SEARCH_PRICE;
}

// Calculate price based on search type
$price = $searchType === 'history' ? $historyPrice : $searchPrice;
?>

<!-- Page Header -->
<div class="page-header" style="background-color: #f8f9fa; padding: 50px 0;">
    <div class="container">
        <h1>PPSR Vehicle Check</h1>
        <p class="lead">Search the Personal Property Securities Register to check if a vehicle has money owing on it</p>
    </div>
</div>

<!-- Search Form Section -->
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="search-form">
                    <h2><?php echo $searchType === 'history' ? 'Vehicle History Check' : 'Standard VIN Check'; ?></h2>
                    <p>Enter the Vehicle Identification Number (VIN) to check if the vehicle has any money owing on it or other security interests registered.</p>
                    
                    <!-- Search Form -->
                    <form id="search-form" action="/api/vin_search.php" method="post">
                        <div class="form-group">
                            <label for="vin">Vehicle Identification Number (VIN):</label>
                            <input type="text" id="vin" name="vin" class="form-control" placeholder="e.g. WVWZZZ1JZXW000001" value="<?php echo htmlspecialchars($vin); ?>" maxlength="17" required>
                            <small class="form-text text-muted">The VIN is a 17-character code that can be found on the vehicle's compliance plate, registration papers, or insurance documents.</small>
                        </div>
                        
                        <input type="hidden" name="search_type" value="<?php echo htmlspecialchars($searchType); ?>">
                        
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">Search PPSR</button>
                        </div>
                    </form>
                    
                    <!-- Search Process Spinner (Hidden by default) -->
                    <div id="search-processing" style="display: none;" class="text-center mt-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Searching...</span>
                        </div>
                        <p class="mt-2">Searching the PPSR database...</p>
                    </div>
                    
                    <!-- Search Error (Hidden by default) -->
                    <div id="search-error" class="alert alert-danger mt-4" style="display: none;"></div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <h3>Search Details</h3>
                        <p><i class="fas fa-info-circle text-primary"></i> <strong><?php echo $searchType === 'history' ? 'Vehicle History Check' : 'Standard VIN Check'; ?></strong></p>
                        <p><i class="fas fa-tag text-primary"></i> <strong>Price: $<?php echo number_format($price, 2); ?> AUD</strong></p>
                        
                        <hr>
                        
                        <h4>What's included:</h4>
                        <ul>
                            <li>Security interest check</li>
                            <li>Vehicle details verification</li>
                            <li>PDF and HTML report formats</li>
                            <?php if ($searchType === 'history'): ?>
                                <li>Vehicle ownership history</li>
                                <li>Registration history</li>
                                <li>Written-off status</li>
                            <?php endif; ?>
                        </ul>
                        
                        <?php if ($searchType === 'standard'): ?>
                            <p class="mt-3"><a href="/pages/search.php?type=history">Need a full history check?</a></p>
                        <?php else: ?>
                            <p class="mt-3"><a href="/pages/search.php">Switch to standard check</a></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <h3>Where to find the VIN</h3>
                        <ul>
                            <li>Vehicle compliance plate (usually in the engine bay or door jamb)</li>
                            <li>Vehicle registration certificate</li>
                            <li>Insurance documents</li>
                            <li>Driver's side dashboard visible through windscreen</li>
                            <li>Service logbook</li>
                        </ul>
                        <p class="mt-3 text-muted">
                            <small>The VIN is a 17-character code that uniquely identifies the vehicle.</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="section" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">How It Works</h2>
        <p class="section-subtitle">A simple process to check if a vehicle has any money owing on it</p>
        
        <div class="row mt-5">
            <div class="col-md-3 text-center">
                <div class="step-icon">
                    <span class="fa-stack fa-2x">
                        <i class="fas fa-circle fa-stack-2x" style="color: #003366;"></i>
                        <i class="fas fa-car fa-stack-1x fa-inverse"></i>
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
                <p>Make a secure payment of $<?php echo number_format($price, 2); ?> AUD to access the PPSR database.</p>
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

<!-- Why Check Section -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Why Check Before You Buy?</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="card-title"><i class="fas fa-exclamation-triangle text-warning"></i> Avoid Financial Risk</h3>
                        <p class="card-text">If you purchase a vehicle with money owing on it, the lender can repossess it, even if you've paid for it in full. A PPSR check reveals any outstanding loans or financial encumbrances.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="card-title"><i class="fas fa-shield-alt text-success"></i> Legal Protection</h3>
                        <p class="card-text">Having a clear PPSR certificate provides legal protection for your purchase. It's an official government record that the vehicle was debt-free at the time of your search.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="card-title"><i class="fas fa-lock text-danger"></i> Identify Stolen Vehicles</h3>
                        <p class="card-text">A comprehensive vehicle check can help identify if a vehicle has been reported stolen, protecting you from purchasing a vehicle with a problematic history.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="card-title"><i class="fas fa-handshake text-primary"></i> Negotiation Power</h3>
                        <p class="card-text">If the check reveals financial encumbrances, you can use this information to negotiate with the seller to clear the debt before purchase or adjust the price accordingly.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript for AJAX form submission -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('search-form');
    const searchProcessing = document.getElementById('search-processing');
    const searchError = document.getElementById('search-error');
    
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate VIN
            const vin = document.getElementById('vin').value.trim().toUpperCase();
            if (vin.length !== 17 || !/^[A-HJ-NPR-Z0-9]{17}$/i.test(vin)) {
                searchError.textContent = 'Please enter a valid 17-character VIN (Vehicle Identification Number).';
                searchError.style.display = 'block';
                document.getElementById('vin').focus();
                return;
            }
            
            // Hide error and show processing
            searchError.style.display = 'none';
            searchProcessing.style.display = 'block';
            
            // Get form data
            const formData = new FormData(searchForm);
            
            // Send AJAX request
            fetch('/api/vin_search.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    // If successful, redirect to payment page or results
                    if (data.payment_required) {
                        window.location.href = data.redirect;
                    } else if (data.search_id) {
                        window.location.href = '/pages/search_results.php?id=' + data.search_id;
                    }
                } else {
                    // Show error message
                    searchError.textContent = data.message || 'An error occurred while processing your search. Please try again.';
                    searchError.style.display = 'block';
                    searchProcessing.style.display = 'none';
                    
                    // If authentication required, redirect to login
                    if (data.redirect && data.redirect.includes('login.php')) {
                        setTimeout(function() {
                            window.location.href = data.redirect;
                        }, 2000);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                searchError.textContent = 'An error occurred while communicating with the server. Please try again.';
                searchError.style.display = 'block';
                searchProcessing.style.display = 'none';
            });
        });
    }
});
</script>
