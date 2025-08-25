<!-- Payment Section Start -->
<div class="container-fluid payment py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Complete Your <span class="text-primary">Payment</span></h1>
            <p class="mb-0">Securely purchase your PPSR report using our trusted payment system</p>
        </div>
        
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="payment-details bg-light rounded p-5">
                    <h3 class="mb-4"><i class="fas fa-car text-primary me-2"></i> Vehicle Details</h3>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>VIN/Registration:</strong></p>
                            <div class="bg-white p-3 rounded">
                                <span id="vinDisplay"><?php echo isset($_GET['identifier']) ? htmlspecialchars($_GET['identifier']) : 'N/A'; ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <p><strong>State:</strong></p>
                            <div class="bg-white p-3 rounded">
                                <span id="stateDisplay"><?php echo isset($_GET['state']) ? htmlspecialchars($_GET['state']) : 'N/A'; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <h3 class="mb-4"><i class="fas fa-file-alt text-primary me-2"></i> Report Includes</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Encumbrance check</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Written-off status</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Stolen vehicle check</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Vehicle details</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Registration details</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.2s">
                <div class="payment-card bg-white rounded p-5 shadow">
                    <h3 class="mb-4"><i class="fas fa-credit-card text-primary me-2"></i> Payment Information</h3>
                    
                    <div class="price-display text-center mb-4 p-4 bg-light rounded">
                        <h4 class="text-muted mb-0">Total Amount</h4>
                        <h1 class="display-4 text-primary">$6.99</h1>
                        <small class="text-muted">Including GST</small>
                    </div>
                    
                    <div class="payment-method">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Secure Payment</h5>
                            <!-- <img src="http://cdn.jsdelivr.net/gh/devicons/devicon/icons/stripe/stripe-original.svg" style="height: 30px;" alt="Stripe"> -->
                        </div>
                        
                        <button id="checkout-button" class="btn btn-primary w-100 py-3">
                            <i class="fas fa-lock me-2"></i> Pay Now
                        </button>
                        
                        <div class="text-center mt-3">
                            <p class="small text-muted">
                                <i class="fas fa-shield-alt me-2"></i> Your payment is securely processed by Stripe
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Payment Section End -->

<!-- Stripe JS -->
<script src="https://js.stripe.com/v3/"></script>
<script>
    // Initialize Stripe with your public key
    const stripe = Stripe('pk_live_51RELMbFstInCsLbCZQIc3qa0kymaSbwtXld8hn00vL1XkHG9qCA1CzYeBKYkkoAtmPgJPxG02HHC6MPCEN6ZIaTU008WcUvxAY');
    
    document.getElementById('checkout-button').addEventListener('click', function() {
        // Show loading state
        const button = document.getElementById('checkout-button');
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Processing...';
        
        // Get the vehicle details from URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const state = urlParams.get('state');
        const identifier = urlParams.get('identifier');
        
        // Call your backend to create the Checkout Session
        fetch('create-checkout.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                priceId: 'price_ppsr', 
                state: state,
                identifier: identifier
            }),
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(session) {
            return stripe.redirectToCheckout({ sessionId: session.id });
        })
        .then(function(result) {
            // If redirectToCheckout fails, display error
            if (result.error) {
                alert(result.error.message);
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-lock me-2"></i> Pay Now';
            }
        })
        .catch(function(error) {
            console.error('Error:', error);
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-lock me-2"></i> Pay Now';
        });
    });
</script>