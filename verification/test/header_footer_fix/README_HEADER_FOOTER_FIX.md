# Header and Footer Fix for PPSR Website

This package contains the files needed to fix the header and footer in the search page of the PPSR website. The fix ensures consistent styling and navigation across the website.

## Files Included

1. **header.php** - New header template with proper navigation and styling
2. **footer.php** - New footer template with site information and links
3. **updated_search.php** - Updated search page that uses the new header and footer

## Installation Instructions

### Step 1: Backup Your Original Files

```
cp /home/ppsrsecuritychec/public_html/includes/search.php /home/ppsrsecuritychec/public_html/includes/search.php.bak
```

### Step 2: Upload the New Files

1. Upload `header.php` to `/home/ppsrsecuritychec/public_html/includes/header.php`
2. Upload `footer.php` to `/home/ppsrsecuritychec/public_html/includes/footer.php`
3. Upload `updated_search.php` to `/home/ppsrsecuritychec/public_html/includes/search.php`

### Step 3: Verify the Fix

1. Visit your website and navigate to the search page
2. Verify that the header and footer are displayed correctly
3. Check that all navigation links in the header and footer work properly
4. Test the page on different screen sizes to ensure responsive behavior

## Key Improvements

1. **Consistent Navigation**: The search page now uses the same header and footer as other pages
2. **Responsive Design**: The header and footer are fully responsive for all screen sizes
3. **Bootstrap Integration**: Uses Bootstrap 5 for modern, responsive styling
4. **Dynamic Active Links**: Navigation links highlight the current page
5. **User Authentication**: Header and footer adapt based on user login status

## Troubleshooting

If you encounter any issues after uploading the files:

1. Check that all three files were uploaded to the correct locations
2. Verify that the index.php file is correctly including the header.php and footer.php files
3. Clear your browser cache and reload the page
4. Check the browser console for any JavaScript errors

If you continue to experience issues, please contact your developer for assistance.
