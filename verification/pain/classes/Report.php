<?php
/**
 * Report class for generating and managing reports
 */
class Report {
    private $db;
    private $search;
    
    /**
     * Constructor
     * 
     * @param Database $db Database connection
     * @param Search $search Search instance
     */
    public function __construct($db, $search) {
        $this->db = $db;
        $this->search = $search;
    }
    
    /**
     * Generate PDF report for a search
     * 
     * @param int $searchId Search ID
     * @return array Status and file path
     */
    public function generatePDF($searchId) {
        // Get search data
        $searchData = $this->search->getById($searchId);
        if (!$searchData) {
            return [
                'status' => false,
                'message' => 'Search not found.'
            ];
        }
        
        // Get result data
        $resultData = $this->search->getResultData($searchId);
        if (!$resultData || empty($resultData['data'])) {
            return [
                'status' => false,
                'message' => 'Search result data not found.'
            ];
        }
        
        // Check if report already exists
        $existingReport = $this->getReportBySearchId($searchId, 'pdf');
        if ($existingReport) {
            return [
                'status' => true,
                'file_path' => $existingReport['file_path'],
                'report_id' => $existingReport['id']
            ];
        }
        
        // Create filename
        $filename = 'ppsr_report_' . $searchId . '_' . date('YmdHis') . '.pdf';
        $filepath = REPORTS_PATH . '/' . $filename;
        
        // Include TCPDF library
        require_once ROOT_PATH . '/vendor/autoload.php';
        
        try {
            // Create new PDF document
            $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
            
            // Set document information
            $pdf->SetCreator('PPSR Check Australia');
            $pdf->SetAuthor('PPSR Check Australia');
            $pdf->SetTitle('PPSR Report - ' . $searchData['search_value']);
            $pdf->SetSubject('PPSR Vehicle Report');
            
            // Remove header/footer
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            
            // Set margins
            $pdf->SetMargins(15, 15, 15);
            $pdf->SetAutoPageBreak(true, 15);
            
            // Add a page
            $pdf->AddPage();
            
            // Set font
            $pdf->SetFont('helvetica', '', 10);
            
            // Add logo
            //$pdf->Image(ROOT_PATH . '/assets/images/logo.png', 15, 15, 50, 0, 'PNG');
            
            // Report title
            $pdf->SetFont('helvetica', 'B', 16);
            $pdf->Cell(0, 15, 'PPSR Vehicle Check Report', 0, 1, 'C');
            $pdf->Ln(5);
            
            // Report information
            $pdf->SetFont('helvetica', 'B', 12);
            $pdf->Cell(0, 10, 'Report Information', 0, 1, 'L');
            $pdf->SetFont('helvetica', '', 10);
            $pdf->Cell(50, 7, 'Search ID:', 0, 0, 'L');
            $pdf->Cell(0, 7, $searchId, 0, 1, 'L');
            $pdf->Cell(50, 7, 'Search Date:', 0, 0, 'L');
            $pdf->Cell(0, 7, date('d-m-Y H:i:s', strtotime($searchData['created_at'])), 0, 1, 'L');
            $pdf->Cell(50, 7, 'Search Type:', 0, 0, 'L');
            $pdf->Cell(0, 7, $searchData['search_type'], 0, 1, 'L');
            $pdf->Cell(50, 7, 'Search Value:', 0, 0, 'L');
            $pdf->Cell(0, 7, $searchData['search_value'], 0, 1, 'L');
            if (!empty($searchData['api_reference'])) {
                $pdf->Cell(50, 7, 'PPSR Reference:', 0, 0, 'L');
                $pdf->Cell(0, 7, $searchData['api_reference'], 0, 1, 'L');
            }
            $pdf->Ln(5);
            
            // Vehicle information
            if (!empty($resultData['data']['SearchBySerialNumberResponseMessage']['VehicleDetails'])) {
                $vehicle = $resultData['data']['SearchBySerialNumberResponseMessage']['VehicleDetails'];
                
                $pdf->SetFont('helvetica', 'B', 12);
                $pdf->Cell(0, 10, 'Vehicle Information', 0, 1, 'L');
                $pdf->SetFont('helvetica', '', 10);
                
                if (!empty($vehicle['Make'])) {
                    $pdf->Cell(50, 7, 'Make:', 0, 0, 'L');
                    $pdf->Cell(0, 7, $vehicle['Make'], 0, 1, 'L');
                }
                
                if (!empty($vehicle['Model'])) {
                    $pdf->Cell(50, 7, 'Model:', 0, 0, 'L');
                    $pdf->Cell(0, 7, $vehicle['Model'], 0, 1, 'L');
                }
                
                if (!empty($vehicle['Year'])) {
                    $pdf->Cell(50, 7, 'Year:', 0, 0, 'L');
                    $pdf->Cell(0, 7, $vehicle['Year'], 0, 1, 'L');
                }
                
                if (!empty($vehicle['VIN'])) {
                    $pdf->Cell(50, 7, 'VIN:', 0, 0, 'L');
                    $pdf->Cell(0, 7, $vehicle['VIN'], 0, 1, 'L');
                }
                
                if (!empty($vehicle['EngineNumber'])) {
                    $pdf->Cell(50, 7, 'Engine Number:', 0, 0, 'L');
                    $pdf->Cell(0, 7, $vehicle['EngineNumber'], 0, 1, 'L');
                }
                
                if (!empty($vehicle['Registration'])) {
                    $pdf->Cell(50, 7, 'Registration:', 0, 0, 'L');
                    $pdf->Cell(0, 7, $vehicle['Registration'], 0, 1, 'L');
                }
                
                if (!empty($vehicle['Color'])) {
                    $pdf->Cell(50, 7, 'Color:', 0, 0, 'L');
                    $pdf->Cell(0, 7, $vehicle['Color'], 0, 1, 'L');
                }
                
                $pdf->Ln(5);
            }
            
            // PPSR Result
            $pdf->SetFont('helvetica', 'B', 12);
            $pdf->Cell(0, 10, 'PPSR Search Result', 0, 1, 'L');
            
            $hasRegistrations = !empty($resultData['data']['SearchBySerialNumberResponseMessage']['Registrations']);
            
            // Security interest
            $pdf->SetFont('helvetica', 'B', 11);
            if ($hasRegistrations) {
                $pdf->SetTextColor(255, 0, 0);
                $pdf->Cell(0, 10, 'SECURITY INTEREST REGISTERED', 0, 1, 'L');
                $pdf->SetTextColor(0, 0, 0);
            } else {
                $pdf->SetTextColor(0, 128, 0);
                $pdf->Cell(0, 10, 'NO SECURITY INTEREST REGISTERED', 0, 1, 'L');
                $pdf->SetTextColor(0, 0, 0);
            }
            
            // Registrations
            if ($hasRegistrations) {
                $registrations = $resultData['data']['SearchBySerialNumberResponseMessage']['Registrations'];
                
                $pdf->SetFont('helvetica', '', 10);
                $pdf->MultiCell(0, 7, "This vehicle has " . count($registrations) . " registration(s) on the PPSR.", 0, 'L');
                $pdf->Ln(3);
                
                foreach ($registrations as $index => $reg) {
                    $pdf->SetFont('helvetica', 'B', 11);
                    $pdf->Cell(0, 10, 'Registration ' . ($index + 1), 0, 1, 'L');
                    $pdf->SetFont('helvetica', '', 10);
                    
                    if (!empty($reg['RegistrationNumber'])) {
                        $pdf->Cell(50, 7, 'Registration Number:', 0, 0, 'L');
                        $pdf->Cell(0, 7, $reg['RegistrationNumber'], 0, 1, 'L');
                    }
                    
                    if (!empty($reg['RegistrationDate'])) {
                        $pdf->Cell(50, 7, 'Registration Date:', 0, 0, 'L');
                        $pdf->Cell(0, 7, $reg['RegistrationDate'], 0, 1, 'L');
                    }
                    
                    if (!empty($reg['ExpiryDate'])) {
                        $pdf->Cell(50, 7, 'Expiry Date:', 0, 0, 'L');
                        $pdf->Cell(0, 7, $reg['ExpiryDate'], 0, 1, 'L');
                    }
                    
                    if (!empty($reg['SecuredParty'])) {
                        $pdf->Cell(50, 7, 'Secured Party:', 0, 0, 'L');
                        $pdf->Cell(0, 7, $reg['SecuredParty'], 0, 1, 'L');
                    }
                    
                    if (!empty($reg['CollateralDescription'])) {
                        $pdf->Cell(50, 7, 'Collateral Description:', 0, 0, 'L');
                        $pdf->MultiCell(0, 7, $reg['CollateralDescription'], 0, 'L');
                    }
                    
                    $pdf->Cell(50, 7, 'PMSI:', 0, 0, 'L');
                    $pdf->Cell(0, 7, (!empty($reg['PMSI']) && $reg['PMSI'] == true) ? 'Yes' : 'No', 0, 1, 'L');
                    
                    $pdf->Ln(3);
                }
                
                // Recommendation
                $pdf->SetFont('helvetica', 'B', 11);
                $pdf->Cell(0, 10, 'Recommendation', 0, 1, 'L');
                $pdf->SetFont('helvetica', '', 10);
                $pdf->MultiCell(0, 7, "This vehicle has security interests registered against it. Contact the secured party before purchasing this vehicle.", 0, 'L');
            } else {
                $pdf->SetFont('helvetica', '', 10);
                $pdf->MultiCell(0, 7, "No security interests found for this vehicle in the PPSR database.", 0, 'L');
            }
            
            // Disclaimer
            $pdf->Ln(10);
            $pdf->SetFont('helvetica', 'I', 8);
            $pdf->MultiCell(0, 5, "Disclaimer: This report is based on information provided by the Personal Property Securities Register (PPSR). While every effort is made to ensure the accuracy of this report, PPSR Check Australia cannot guarantee the accuracy or completeness of the information. This report should be used as a guide only and should not be relied upon as a substitute for professional advice.", 0, 'L');
            
            // Footer
            $pdf->Ln(5);
            $pdf->SetFont('helvetica', '', 8);
            $pdf->Cell(0, 5, 'Report generated by PPSR Check Australia - ' . date('d/m/Y H:i:s'), 0, 1, 'C');
            $pdf->Cell(0, 5, 'www.ppsrcheck.com.au', 0, 1, 'C');
            
            // Output PDF
            $pdf->Output($filepath, 'F');
            
            // Save report to database
            $reportId = $this->saveReport($searchId, 'pdf', $filename);
            
            return [
                'status' => true,
                'file_path' => $filename,
                'report_id' => $reportId
            ];
            
        } catch (Exception $e) {
            return [
                'status' => false,
                'message' => 'Failed to generate PDF report: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Generate HTML report for a search
     * 
     * @param int $searchId Search ID
     * @return array Status and HTML content
     */
    public function generateHTML($searchId) {
        // Get search data
        $searchData = $this->search->getById($searchId);
        if (!$searchData) {
            return [
                'status' => false,
                'message' => 'Search not found.'
            ];
        }
        
        // Get result data
        $resultData = $this->search->getResultData($searchId);
        if (!$resultData || empty($resultData['data'])) {
            return [
                'status' => false,
                'message' => 'Search result data not found.'
            ];
        }
        
        // Check if report already exists
        $existingReport = $this->getReportBySearchId($searchId, 'html');
        if ($existingReport) {
            // Get the HTML content from file
            $htmlContent = file_get_contents(REPORTS_PATH . '/' . $existingReport['file_path']);
            
            return [
                'status' => true,
                'html' => $htmlContent,
                'report_id' => $existingReport['id']
            ];
        }
        
        // Create filename
        $filename = 'ppsr_report_' . $searchId . '_' . date('YmdHis') . '.html';
        $filepath = REPORTS_PATH . '/' . $filename;
        
        try {
            // Extract data for template
            $data = $resultData['data']['SearchBySerialNumberResponseMessage'] ?? [];
            $vehicle = $data['VehicleDetails'] ?? [];
            $registrations = $data['Registrations'] ?? [];
            $hasRegistrations = !empty($registrations);
            
            // Generate HTML content
            $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPSR Vehicle Check Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #003366;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .logo {
            max-width: 200px;
            margin-bottom: 15px;
        }
        h1 {
            color: #003366;
            font-size: 24px;
            margin: 0 0 10px 0;
        }
        h2 {
            color: #003366;
            font-size: 18px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin: 20px 0 10px 0;
        }
        .section {
            margin-bottom: 20px;
        }
        .row {
            display: flex;
            margin-bottom: 5px;
        }
        .label {
            width: 180px;
            font-weight: bold;
        }
        .value {
            flex: 1;
        }
        .status {
            font-size: 18px;
            font-weight: bold;
            padding: 10px;
            margin: 10px 0;
        }
        .status.clear {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left: 5px solid #2e7d32;
        }
        .status.alert {
            background-color: #ffebee;
            color: #c62828;
            border-left: 5px solid #c62828;
        }
        .registration {
            background-color: #f5f5f5;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .recommendation {
            background-color: #fff3e0;
            padding: 15px;
            margin: 20px 0;
            border-left: 5px solid #f57c00;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            text-align: center;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .disclaimer {
            font-size: 12px;
            font-style: italic;
            color: #666;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>PPSR Vehicle Check Report</h1>
            <p>Personal Property Securities Register Check</p>
        </div>
        
        <div class="section">
            <h2>Report Information</h2>
            <div class="row">
                <div class="label">Search ID:</div>
                <div class="value">' . $searchId . '</div>
            </div>
            <div class="row">
                <div class="label">Search Date:</div>
                <div class="value">' . date('d-m-Y H:i:s', strtotime($searchData['created_at'])) . '</div>
            </div>
            <div class="row">
                <div class="label">Search Type:</div>
                <div class="value">' . $searchData['search_type'] . '</div>
            </div>
            <div class="row">
                <div class="label">Search Value:</div>
                <div class="value">' . $searchData['search_value'] . '</div>
            </div>';
            
            if (!empty($searchData['api_reference'])) {
                $html .= '
            <div class="row">
                <div class="label">PPSR Reference:</div>
                <div class="value">' . $searchData['api_reference'] . '</div>
            </div>';
            }
            
            $html .= '
        </div>';
        
            if (!empty($vehicle)) {
                $html .= '
        <div class="section">
            <h2>Vehicle Information</h2>';
                
                if (!empty($vehicle['Make'])) {
                    $html .= '
            <div class="row">
                <div class="label">Make:</div>
                <div class="value">' . $vehicle['Make'] . '</div>
            </div>';
                }
                
                if (!empty($vehicle['Model'])) {
                    $html .= '
            <div class="row">
                <div class="label">Model:</div>
                <div class="value">' . $vehicle['Model'] . '</div>
            </div>';
                }
                
                if (!empty($vehicle['Year'])) {
                    $html .= '
            <div class="row">
                <div class="label">Year:</div>
                <div class="value">' . $vehicle['Year'] . '</div>
            </div>';
                }
                
                if (!empty($vehicle['VIN'])) {
                    $html .= '
            <div class="row">
                <div class="label">VIN:</div>
                <div class="value">' . $vehicle['VIN'] . '</div>
            </div>';
                }
                
                if (!empty($vehicle['EngineNumber'])) {
                    $html .= '
            <div class="row">
                <div class="label">Engine Number:</div>
                <div class="value">' . $vehicle['EngineNumber'] . '</div>
            </div>';
                }
                
                if (!empty($vehicle['Registration'])) {
                    $html .= '
            <div class="row">
                <div class="label">Registration:</div>
                <div class="value">' . $vehicle['Registration'] . '</div>
            </div>';
                }
                
                if (!empty($vehicle['Color'])) {
                    $html .= '
            <div class="row">
                <div class="label">Color:</div>
                <div class="value">' . $vehicle['Color'] . '</div>
            </div>';
                }
                
                $html .= '
        </div>';
            }
            
            $html .= '
        <div class="section">
            <h2>PPSR Search Result</h2>';
            
            if ($hasRegistrations) {
                $html .= '
            <div class="status alert">SECURITY INTEREST REGISTERED</div>
            <p>This vehicle has ' . count($registrations) . ' registration(s) on the PPSR.</p>';
                
                foreach ($registrations as $index => $reg) {
                    $html .= '
            <div class="registration">
                <h3>Registration ' . ($index + 1) . '</h3>';
                    
                    if (!empty($reg['RegistrationNumber'])) {
                        $html .= '
                <div class="row">
                    <div class="label">Registration Number:</div>
                    <div class="value">' . $reg['RegistrationNumber'] . '</div>
                </div>';
                    }
                    
                    if (!empty($reg['RegistrationDate'])) {
                        $html .= '
                <div class="row">
                    <div class="label">Registration Date:</div>
                    <div class="value">' . $reg['RegistrationDate'] . '</div>
                </div>';
                    }
                    
                    if (!empty($reg['ExpiryDate'])) {
                        $html .= '
                <div class="row">
                    <div class="label">Expiry Date:</div>
                    <div class="value">' . $reg['ExpiryDate'] . '</div>
                </div>';
                    }
                    
                    if (!empty($reg['SecuredParty'])) {
                        $html .= '
                <div class="row">
                    <div class="label">Secured Party:</div>
                    <div class="value">' . $reg['SecuredParty'] . '</div>
                </div>';
                    }
                    
                    if (!empty($reg['CollateralDescription'])) {
                        $html .= '
                <div class="row">
                    <div class="label">Collateral Description:</div>
                    <div class="value">' . $reg['CollateralDescription'] . '</div>
                </div>';
                    }
                    
                    $html .= '
                <div class="row">
                    <div class="label">PMSI:</div>
                    <div class="value">' . ((!empty($reg['PMSI']) && $reg['PMSI'] == true) ? 'Yes' : 'No') . '</div>
                </div>
            </div>';
                }
                
                $html .= '
            <div class="recommendation">
                <h3>Recommendation</h3>
                <p>This vehicle has security interests registered against it. Contact the secured party before purchasing this vehicle.</p>
            </div>';
            } else {
                $html .= '
            <div class="status clear">NO SECURITY INTEREST REGISTERED</div>
            <p>No security interests found for this vehicle in the PPSR database.</p>';
            }
            
            $html .= '
            <div class="disclaimer">
                Disclaimer: This report is based on information provided by the Personal Property Securities Register (PPSR). 
                While every effort is made to ensure the accuracy of this report, PPSR Check Australia cannot guarantee the 
                accuracy or completeness of the information. This report should be used as a guide only and should not be 
                relied upon as a substitute for professional advice.
            </div>
        </div>
        
        <div class="footer">
            <p>Report generated by PPSR Check Australia - ' . date('d/m/Y H:i:s') . '</p>
            <p>www.ppsrcheck.com.au</p>
        </div>
    </div>
</body>
</html>';
            
            // Save HTML to file
            file_put_contents($filepath, $html);
            
            // Save report to database
            $reportId = $this->saveReport($searchId, 'html', $filename);
            
            return [
                'status' => true,
                'html' => $html,
                'report_id' => $reportId
            ];
            
        } catch (Exception $e) {
            return [
                'status' => false,
                'message' => 'Failed to generate HTML report: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Save report to database
     * 
     * @param int $searchId Search ID
     * @param string $reportType Report type (pdf, html)
     * @param string $filePath File path
     * @return int Report ID
     */
    private function saveReport($searchId, $reportType, $filePath) {
        $sql = "INSERT INTO reports (search_id, report_type, file_path) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iss", $searchId, $reportType, $filePath);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to save report: ' . $stmt->error);
        }
        
        return $this->db->getLastId();
    }
    
    /**
     * Get report by search ID and type
     * 
     * @param int $searchId Search ID
     * @param string $reportType Report type (pdf, html)
     * @return array|false Report data or false
     */
    public function getReportBySearchId($searchId, $reportType) {
        $sql = "SELECT * FROM reports WHERE search_id = ? AND report_type = ? ORDER BY created_at DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("is", $searchId, $reportType);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
    
    /**
     * Get report by ID
     * 
     * @param int $reportId Report ID
     * @return array|false Report data or false
     */
    public function getReportById($reportId) {
        $sql = "SELECT r.*, s.search_value, s.search_type, s.user_id, s.created_at as search_date 
                FROM reports r
                JOIN searches s ON r.search_id = s.id
                WHERE r.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $reportId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
    
    /**
     * Get reports by search ID
     * 
     * @param int $searchId Search ID
     * @return array Reports data
     */
    public function getReportsBySearchId($searchId) {
        $sql = "SELECT * FROM reports WHERE search_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $searchId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $reports = [];
        while ($row = $result->fetch_assoc()) {
            $reports[] = $row;
        }
        
        return $reports;
    }
    
    /**
     * Get all reports (for admin)
     * 
     * @param int $limit Results per page
     * @param int $offset Pagination offset
     * @param string $search Search term
     * @return array Reports data
     */
    public function getAllReports($limit = 20, $offset = 0, $search = '') {
        $sql = "SELECT r.*, s.search_value, s.search_type, u.first_name, u.last_name, u.email
                FROM reports r
                JOIN searches s ON r.search_id = s.id
                JOIN users u ON s.user_id = u.id";
        $params = [];
        $types = "";
        
        if (!empty($search)) {
            $sql .= " WHERE s.search_value LIKE ? OR u.email LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
            $types = "ssss";
        }
        
        $sql .= " ORDER BY r.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= "ii";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $reports = [];
        while ($row = $result->fetch_assoc()) {
            $reports[] = $row;
        }
        
        return $reports;
    }
    
    /**
     * Count total reports (for pagination)
     * 
     * @param string $search Search term
     * @return int Total count
     */
    public function countAllReports($search = '') {
        $sql = "SELECT COUNT(*) as total 
                FROM reports r
                JOIN searches s ON r.search_id = s.id
                JOIN users u ON s.user_id = u.id";
        $params = [];
        $types = "";
        
        if (!empty($search)) {
            $sql .= " WHERE s.search_value LIKE ? OR u.email LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
            $types = "ssss";
        }
        
        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['total'];
    }
    
    /**
     * Delete a report
     * 
     * @param int $reportId Report ID
     * @return bool Success or failure
     */
    public function deleteReport($reportId) {
        // Get report data to delete file
        $report = $this->getReportById($reportId);
        if ($report && !empty($report['file_path'])) {
            $filePath = REPORTS_PATH . '/' . $report['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        // Delete from database
        $sql = "DELETE FROM reports WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $reportId);
        
        return $stmt->execute();
    }
}
