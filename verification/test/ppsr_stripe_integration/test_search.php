<?php
/**
 * Test Search Page
 * 
 * This file provides a simplified search interface that maintains the Stripe payment process.
 */

require_once 'includes/functions.php';
require_once 'includes/config.php';

if (!function_exists('sanitizeInput')) {
    function sanitizeInput($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$stripePublicKey = '';
if (defined('STRIPE_PUBLIC_KEY')) {
    $stripePublicKey = STRIPE_PUBLIC_KEY;
} elseif (file_exists(__DIR__ . '/.env')) {
    $env = parse_ini_file(__DIR__ . '/.env');
    $stripePublicKey = $env['STRIPE_PUBLIC'] ?? '';
}

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'payment_failed':
            $error = "Payment failed. Please try again.";
            break;
        case 'no_results':
            $error = "No search results found. Please try again.";
            break;
        default:
            $error = "An error occurred. Please try again.";
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Search Page - With Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Load Stripe.js directly from CDN -->
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
    <div class="container mt-5">
        <div class="text-center mb-4">
            <h2>Test Search Page - With Payment</h2>
        </div>
        
        <?php if (isset($error)): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form id="search-form" method="post">
                    <div class="mb-3">
                        <label for="identifier" class="form-label">Enter VIN or Registration Plate:</label>
                        <input type="text" class="form-control" id="identifier" name="identifier" required>
                        <div class="form-text">For VIN, enter all 17 characters. For registration plates, enter the plate number.</div>
                    </div>
                    
                    <div class="mb-3" id="state-container" style="display: none;">
                        <label for="state" class="form-label">Registration State:</label>
                        <select class="form-control" id="state" name="state">
                            <option value="">Select State</option>
                            <option value="ACT">Australian Capital Territory</option>
                            <option value="NSW">New South Wales</option>
                            <option value="NT">Northern Territory</option>
                            <option value="QLD">Queensland</option>
                            <option value="SA">South Australia</option>
                            <option value="TAS">Tasmania</option>
                            <option value="VIC">Victoria</option>
                            <option value="WA">Western Australia</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        let stripePublicKey = '<?php echo $stripePublicKey; ?>';
        let stripe = null;
        
        if (stripePublicKey) {
            try {
                stripe = Stripe(stripePublicKey);
            } catch (error) {
                console.error('Error initializing Stripe:', error);
            }
        }
        
        document.getElementById('identifier').addEventListener('input', function() {
            const value = this.value.trim();
            const isVin = value.length === 17 && /^[A-HJ-NPR-Z0-9]{17}$/i.test(value);
            
            if (!isVin && value.length > 0) {
                document.getElementById('state-container').style.display = 'block';
            } else {
                document.getElementById('state-container').style.display = 'none';
            }
        });
        
        document.getElementById('search-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const identifier = document.getElementById('identifier').value.trim();
            const stateElement = document.getElementById('state');
            const state = stateElement.style.display !== 'none' ? stateElement.value : null;
            
            if (!identifier) {
                alert('Please enter a VIN or registration number.');
                return;
            }
            
            if (identifier.length !== 17 && (!state || state === '')) {
                alert('Please select a state for the registration plate.');
                return;
            }
            
            const formData = new FormData();
            formData.append('identifier', identifier);
            if (state) {
                formData.append('state', state);
            }
            
            try {
                if (!stripe) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = 'process_search.php';
                    form.style.display = 'none';
                    
                    const identifierInput = document.createElement('input');
                    identifierInput.type = 'hidden';
                    identifierInput.name = 'identifier';
                    identifierInput.value = identifier;
                    form.appendChild(identifierInput);
                    
                    if (state) {
                        const stateInput = document.createElement('input');
                        stateInput.type = 'hidden';
                        stateInput.name = 'state';
                        stateInput.value = state;
                        form.appendChild(stateInput);
                    }
                    
                    document.body.appendChild(form);
                    form.submit();
                    return;
                }
                
                const response = await fetch('https://ppsrsecuritycheck.com.au/create-checkout.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = data.checkout_url;
                } else {
                    alert(data.error || 'An error occurred. Please try again.');
                }
            } catch (error) {
                alert('An error occurred. Please try again.');
                console.error('Error:', error);
            }
        });
    </script>
</body>
</html>
