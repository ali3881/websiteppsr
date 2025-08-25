<?php
// Simple test file with no dependencies
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple Test Page</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            padding: 20px;
            background-color: #f0f0f0;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 { color: #0066CC; }
        
        /* Preview reload button styles */
        .preview-reload-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 10px 15px;
            background-color: #0066CC;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            z-index: 9999;
        }
        
        .preview-reload-btn:hover {
            background-color: #0055a5;
            transform: scale(1.05);
        }
        
        .preview-reload-btn:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>PPSR Check Australia - Test Page</h1>
        <p>If you can see this page, PHP is working correctly!</p>
        <p>Current time: <?php echo date('Y-m-d H:i:s'); ?></p>
        <p>PHP Version: <?php echo phpversion(); ?></p>
        <p>This page includes the new one-click preview reload button in the bottom right corner.</p>
    </div>
    
    <!-- One-click preview reload button -->
    <button id="preview-reload-button" class="preview-reload-btn">
        <i class="fas fa-sync-alt"></i> Reload Preview
    </button>
    
    <script>
        // Add click event to reload button
        document.getElementById('preview-reload-button').addEventListener('click', function() {
            // Add loading effect
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Reloading...';
            
            // Reload the page
            setTimeout(() => {
                window.location.reload();
            }, 300);
        });
    </script>
</body>
</html>