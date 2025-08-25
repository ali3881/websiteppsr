/**
 * Main JavaScript file for PPSR Check Australia
 */

document.addEventListener('DOMContentLoaded', function() {
    // Create and add the reload button
    addReloadButton();
    
    // Mobile navigation toggle
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // Function to create and add the reload button
    function addReloadButton() {
        const reloadButton = document.createElement('button');
        reloadButton.id = 'preview-reload-button';
        reloadButton.innerHTML = '<i class="fas fa-sync-alt"></i> Reload Preview';
        reloadButton.className = 'preview-reload-btn';
        reloadButton.style.position = 'fixed';
        reloadButton.style.bottom = '20px';
        reloadButton.style.right = '20px';
        reloadButton.style.zIndex = '9999';
        reloadButton.style.padding = '10px 15px';
        reloadButton.style.backgroundColor = '#0066CC';
        reloadButton.style.color = 'white';
        reloadButton.style.border = 'none';
        reloadButton.style.borderRadius = '5px';
        reloadButton.style.cursor = 'pointer';
        reloadButton.style.boxShadow = '0 2px 5px rgba(0,0,0,0.2)';
        reloadButton.style.display = 'flex';
        reloadButton.style.alignItems = 'center';
        reloadButton.style.gap = '5px';
        reloadButton.style.fontSize = '14px';
        
        // Add hover effect
        reloadButton.addEventListener('mouseover', function() {
            this.style.backgroundColor = '#0055a5';
        });
        
        reloadButton.addEventListener('mouseout', function() {
            this.style.backgroundColor = '#0066CC';
        });
        
        // Add click event
        reloadButton.addEventListener('click', function() {
            // Add loading effect
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Reloading...';
            
            // Reload the page
            setTimeout(() => {
                window.location.reload();
            }, 300);
        });
        
        // Add to document
        document.body.appendChild(reloadButton);
    }
    
    // VIN validation for search form
    const vinInput = document.getElementById('vin');
    const searchForm = document.getElementById('search-form');
    
    if (searchForm && vinInput) {
        searchForm.addEventListener('submit', function(e) {
            const vin = vinInput.value.trim().toUpperCase();
            
            // Basic VIN validation (17 characters for most countries including Australia)
            if (vin.length !== 17 || !/^[A-HJ-NPR-Z0-9]{17}$/i.test(vin)) {
                e.preventDefault();
                alert('Please enter a valid 17-character VIN (Vehicle Identification Number).');
                vinInput.focus();
                return false;
            }
            
            // Set the VIN to uppercase for consistency
            vinInput.value = vin;
        });
    }
    
    // Payment processing with Stripe
    const stripeForm = document.getElementById('payment-form');
    
    if (stripeForm && typeof Stripe !== 'undefined') {
        // Get Stripe public key from data attribute
        const stripeKey = stripeForm.getAttribute('data-stripe-key');
        
        if (stripeKey) {
            const stripe = Stripe(stripeKey);
            const elements = stripe.elements();
            
            // Create card element
            const cardElement = elements.create('card', {
                style: {
                    base: {
                        color: '#32325d',
                        fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                        fontSmoothing: 'antialiased',
                        fontSize: '16px',
                        '::placeholder': {
                            color: '#aab7c4'
                        }
                    },
                    invalid: {
                        color: '#dc3545',
                        iconColor: '#dc3545'
                    }
                }
            });
            
            // Mount the card element
            cardElement.mount('#card-element');
            
            // Handle validation errors
            cardElement.addEventListener('change', function(event) {
                const displayError = document.getElementById('card-errors');
                if (event.error) {
                    displayError.textContent = event.error.message;
                } else {
                    displayError.textContent = '';
                }
            });
            
            // Handle form submission
            stripeForm.addEventListener('submit', function(event) {
                event.preventDefault();
                
                // Disable the submit button to prevent multiple submissions
                document.getElementById('submit-payment').disabled = true;
                
                const clientSecret = stripeForm.getAttribute('data-client-secret');
                
                stripe.confirmCardPayment(clientSecret, {
                    payment_method: {
                        card: cardElement,
                        billing_details: {
                            name: document.getElementById('cardholder-name').value
                        }
                    }
                }).then(function(result) {
                    if (result.error) {
                        // Show error to customer
                        const errorElement = document.getElementById('card-errors');
                        errorElement.textContent = result.error.message;
                        document.getElementById('submit-payment').disabled = false;
                    } else {
                        // Payment succeeded, redirect to success page
                        if (result.paymentIntent.status === 'succeeded') {
                            window.location.href = 'payment/success.php?payment_intent=' + result.paymentIntent.id;
                        }
                    }
                });
            });
        }
    }
    
    // Confirmation dialogs for delete actions
    const deleteButtons = document.querySelectorAll('.delete-confirm');
    
    if (deleteButtons.length > 0) {
        deleteButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
    }
    
    // Admin panel charts
    const searchesChart = document.getElementById('searches-chart');
    const revenueChart = document.getElementById('revenue-chart');
    
    if (searchesChart && typeof Chart !== 'undefined') {
        // Assume chart data is passed via data attributes
        const labels = JSON.parse(searchesChart.getAttribute('data-labels') || '[]');
        const data = JSON.parse(searchesChart.getAttribute('data-values') || '[]');
        
        new Chart(searchesChart, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Searches',
                    data: data,
                    backgroundColor: 'rgba(0, 102, 204, 0.2)',
                    borderColor: 'rgba(0, 102, 204, 1)',
                    borderWidth: 2,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }
    
    if (revenueChart && typeof Chart !== 'undefined') {
        // Assume chart data is passed via data attributes
        const labels = JSON.parse(revenueChart.getAttribute('data-labels') || '[]');
        const data = JSON.parse(revenueChart.getAttribute('data-values') || '[]');
        
        new Chart(revenueChart, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Revenue (AUD)',
                    data: data,
                    backgroundColor: 'rgba(0, 51, 102, 0.7)',
                    borderColor: 'rgba(0, 51, 102, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    }
                }
            }
        });
    }
    
    // DataTables initialization
    if (typeof $.fn.DataTable !== 'undefined') {
        $('.data-table').DataTable({
            responsive: true,
            pageLength: 25,
            language: {
                search: "Search:",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            }
        });
    }
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    
    if (alerts.length > 0) {
        alerts.forEach(function(alert) {
            setTimeout(function() {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            }, 5000);
        });
    }
});
