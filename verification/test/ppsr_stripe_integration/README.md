
This package contains all the files needed to fix the issues with your PPSR website and implement Stripe-hosted checkout.


1. **api_client.php** - Fixed version that checks if the 'request_type' column exists before using it
2. **process_search.php** - Handles form submissions and redirects to Stripe Checkout
3. **create-checkout.php** - Creates a Stripe checkout session and redirects to Stripe's hosted payment page
4. **payment_success.php** - Handles successful payments and initiates the PPSR search
5. **payment_cancelled.html** - Page for cancelled payments
6. **search_results.php** - Displays search results after successful payment
7. **test_search.php** - Fixed version that properly loads the Stripe library
8. **add_request_type_column.sql** - SQL script to add the missing column (optional)


1. Backup your original files:
   ```
   cp /home/ppsrsecuritychec/public_html/includes/api_client.php /home/ppsrsecuritychec/public_html/includes/api_client.php.bak
   ```

2. Upload the fixed api_client.php file:
   ```
   Upload api_client.php to /home/ppsrsecuritychec/public_html/includes/api_client.php
   ```

3. Upload the new files:
   ```
   Upload process_search.php to /home/ppsrsecuritychec/public_html/process_search.php
   Upload create-checkout.php to /home/ppsrsecuritychec/public_html/create-checkout.php
   Upload payment_success.php to /home/ppsrsecuritychec/public_html/payment_success.php
   Upload payment_cancelled.html to /home/ppsrsecuritychec/public_html/payment_cancelled.html
   Upload search_results.php to /home/ppsrsecuritychec/public_html/search_results.php
   Upload test_search.php to /home/ppsrsecuritychec/public_html/test_search.php
   ```

4. Update your includes/search.php file to use process_search.php:
   ```php
   <form id="search-form" method="post" action="process_search.php">
   ```

5. Make sure your config.php file has the correct database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'ppsrsecuritychec_ppsr_db');
   define('DB_PASS', 'ppsrsecuritychec_ppsr_db');
   define('DB_NAME', 'ppsrsecuritychec_ppsr_db');
   ```

6. Make sure your config.php file has the correct Stripe API keys:
   ```php
   define('STRIPE_PUBLIC_KEY', 'your_stripe_public_key');
   define('STRIPE_SECRET_KEY', 'your_stripe_secret_key');
   ```

7. Make sure your config.php file has the correct site URL:
   ```php
   define('SITE_URL', 'https://ppsrsecuritycheck.com.au');
   ```


After installing, verify that:
1. The "Unknown column 'request_type'" error is resolved
2. The "Stripe library not found" error is resolved
3. The search form submits to process_search.php without 404 errors
4. The process_search.php redirects to Stripe's hosted checkout page
5. Successful payments redirect to the search results page
6. Cancelled payments redirect to the payment_cancelled.html page
7. All URLs use the production domain (https://ppsrsecuritycheck.com.au)


If you prefer to add the 'request_type' column to your database instead of using the check in api_client.php, you can run the SQL script:

```sql
ALTER TABLE api_logs ADD COLUMN request_type VARCHAR(50) AFTER user_id;
```

This will add the column to your database and you can use the original api_client.php file.
