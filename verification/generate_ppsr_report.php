<?php
session_start();
require_once('fpdf.php'); // FPDF library for PDF

// CONFIG
$client_id = "UIjBTaQWqDrOUwrIKF6k";
$client_secret = "b1b562dd-0fdf-45cd-9af1-9189cc2424a3";
$token_url = "https://api.dev.infoagent.com.au/open-api/v1/ivds/oauth/token";
$report_url = "https://api.dev.infoagent.com.au/open-api/v1/ivds/au/ppsr/report";
$certificate_url = "https://api.dev.infoagent.com.au/open-api/v1/ivds/au/ppsr/certificate";

// TOKEN CACHING
function getCachedToken() {
    if (isset($_SESSION['access_token']) && time() < $_SESSION['token_expiry']) {
        return $_SESSION['access_token'];
    }
    return null;
}

function fetchNewToken($client_id, $client_secret, $token_url) {
    $data = http_build_query([
        "grant_type" => "client_credentials",
        "client_id" => $client_id,
        "client_secret" => $client_secret
    ]);

    $headers = ["Content-Type: application/x-www-form-urlencoded"];
    $ch = curl_init($token_url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    $result = json_decode($response, true);

    if (isset($result['access_token'])) {
        $_SESSION['access_token'] = $result['access_token'];
        $_SESSION['token_expiry'] = time() + $result['expires_in'] - 60; // buffer
        return $result['access_token'];
    }
    return null;
}

function getAccessToken() {
    $cached = getCachedToken();
    return $cached ?: fetchNewToken($GLOBALS['client_id'], $GLOBALS['client_secret'], $GLOBALS['token_url']);
}

function generateReport($token, $vin) {
    $data = [
        "vin" => $vin,
        "state" => "NSW",
        "searchType" => "VIN"
    ];
    $headers = ["Authorization: Bearer $token", "Content-Type: application/json"];
    $ch = curl_init($GLOBALS['report_url']);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

function fetchCertificate($token, $reportId) {
    $url = $GLOBALS['certificate_url'] . "?reportId=" . urlencode($reportId);
    $headers = ["Authorization: Bearer $token"];
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

function downloadPdf($certText) {
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 10);
    $pdf->MultiCell(0, 5, $certText);
    $pdf->Output('D', 'PPSR_Certificate.pdf');
    exit;
}

function downloadCsv($report) {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=ppsr_report.csv");
    $out = fopen("php://output", "w");
    fputcsv($out, array_keys($report));
    fputcsv($out, array_values($report));
    fclose($out);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PPSR Tool</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; background: #f9f9f9; }
        .box { background: white; padding: 20px; border-radius: 8px; max-width: 800px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input[type=text] { width: 100%; padding: 10px; margin-top: 10px; }
        button { margin-top: 10px; padding: 10px 20px; cursor: pointer; }
        pre { background: #eee; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
<div class="box">
    <h2>PPSR Report Generator</h2>
    <form method="post">
        <input type="text" name="vin" placeholder="Enter VIN" required>
        <button type="submit" name="submit">Get Report</button>
    </form>

<?php
if (isset($_POST['submit']) && !empty($_POST['vin'])) {
    $vin = trim($_POST['vin']);
    $token = getAccessToken();

    if (!$token) {
        echo "<p>Error: Failed to authenticate.</p>";
        exit;
    }

    $report = generateReport($token, $vin);
    if (!$report || isset($report['error'])) {
        echo "<p>Error retrieving report.</p>";
        exit;
    }

    $reportId = $report['reportId'] ?? null;
    echo "<h3>Report Summary</h3><pre>" . json_encode($report, JSON_PRETTY_PRINT) . "</pre>";

    if ($reportId) {
        $cert = fetchCertificate($token, $reportId);
        $certText = $cert['certificate']['text'] ?? 'Not available';
        echo "<h3>Certificate (Partial)</h3><pre>" . substr($certText, 0, 1000) . "...</pre>";

        // Options to download
        echo '<form method="post" style="display:inline;">';
        echo '<input type="hidden" name="csv_data" value=\'' . base64_encode(json_encode($report)) . '\'>';
        echo '<button type="submit" name="download_csv">Download CSV</button>';
        echo '</form>';

        echo '<form method="post" style="display:inline;">';
        echo '<input type="hidden" name="pdf_text" value="' . htmlspecialchars($certText) . '">';
        echo '<button type="submit" name="download_pdf">Download PDF</button>';
        echo '</form>';
    }
}

if (isset($_POST['download_pdf']) && !empty($_POST['pdf_text'])) {
    downloadPdf($_POST['pdf_text']);
}

if (isset($_POST['download_csv']) && !empty($_POST['csv_data'])) {
    $report = json_decode(base64_decode($_POST['csv_data']), true);
    downloadCsv($report);
}
?>
</div>
</body>
</html>
