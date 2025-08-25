<?php
$session_id = $_GET['session_id'] ?? '';
$state = $_GET['state'] ?? '';
$identifier = $_GET['identifier'] ?? '';

$redirect_url = "https://apiwebsite.liquidscreedoffice.com/verification/index.php?page=search&session_id=" . urlencode($session_id) . "&state=" . urlencode($state) . "&identifier=" . urlencode($identifier);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Success - PPSR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background-color: #fff;
      font-family: 'Inter', sans-serif;
      color: #000;
    }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      animation: fadeIn 1s ease-in-out;
    }
    .btn-red {
      background-color: #dc3545;
      color: #fff;
      font-weight: 600;
    }
    .btn-red:hover {
      background-color: #b02a37;
    }
    .btn-outline-black {
      border: 1px solid #000;
      color: #000;
      font-weight: 600;
    }
    .btn-outline-black:hover {
      background-color: #000;
      color: #fff;
    }
    .progress {
      height: 22px;
      border-radius: 50px;
    }
    .progress-bar {
      transition: width 0.1s ease;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    .fade-in {
      animation: fadeIn 1s ease-in-out;
    }
    .spinner-border {
      width: 2rem;
      height: 2rem;
    }
  </style>
</head>
<body>
  <div class="container py-5 text-center">
    <div class="card mx-auto p-5 fade-in" style="max-width: 600px;">
      <div class="mb-4">
        <h2 class="text-success">🎉 Payment Successful</h2>
        <p class="lead">Thank you, <strong>For Payments</strong>!</p>
        <p class="text-muted">We’re fetching your verification report...</p>
      </div>

      <div class="mb-4">
        <div class="progress">
          <div id="progressBar" class="progress-bar bg-danger progress-bar-striped progress-bar-animated" style="width: 0%">0%</div>
        </div>
        <div class="mt-3 text-muted d-flex justify-content-center align-items-center gap-2">
          <div class="spinner-border text-danger" role="status"></div>
          <span>Processing...</span>
        </div>
      </div>

      <div id="actions" class="d-none mt-4">
        <a href="<?= $redirect_url ?>" class="btn btn-red me-2">📄 View Full Report</a>
        <button onclick="window.print()" class="btn btn-outline-black">⬇️ Download PDF</button>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script>
    let progress = 0;
    const progressBar = document.getElementById('progressBar');
    const actions = document.getElementById('actions');
    const redirectUrl = "<?= $redirect_url ?>";

    const interval = setInterval(() => {
      progress++;
      progressBar.style.width = progress + '%';
      progressBar.innerText = progress + '%';

      if (progress >= 100) {
        clearInterval(interval);
        //actions.classList.remove('d-none');
        setTimeout(() => {
          window.location.href = redirectUrl;
        }, 3000);
      }
    }, 40); // ~5 seconds
  </script>
</body>
</html>
