<?php
/**
 * Export Container Loading Report to PDF
 * Uses TCPDF library for PDF generation
 * Responsive layout with text wrapping
 */

require_once '../config/database.php';
require_once '../vendor/tcpdf/tcpdf.php';

// Get report ID
$report_id = intval($_GET['id'] ?? 0);

if ($report_id <= 0) {
    die('Invalid report ID.');
}

// Get database connection
$conn = getDBConnection();
if (!$conn) {
    die('Database connection failed.');
}

/**
 * Format date from YYYY-MM-DD to DD / MM / YYYY
 */
function formatDateDisplay($dateStr) {
    if (empty($dateStr)) return '-';
    $parts = explode('-', $dateStr);
    if (count($parts) !== 3) return $dateStr;
    return $parts[2] . ' / ' . $parts[1] . ' / ' . $parts[0];
}

try {
    // Fetch main report
    $sql = "SELECT * FROM container_reports WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $report_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $report = $result->fetch_assoc();
    $stmt->close();
    
    if (!$report) {
        throw new Exception('Report not found.');
    }
    
    // Fetch batches
    $batch_sql = "SELECT * FROM report_batches WHERE report_id = ? ORDER BY id";
    $batch_stmt = $conn->prepare($batch_sql);
    $batch_stmt->bind_param('i', $report_id);
    $batch_stmt->execute();
    $batch_result = $batch_stmt->get_result();
    $batches = [];
    while ($row = $batch_result->fetch_assoc()) {
        $batches[] = $row;
    }
    $batch_stmt->close();
    
    // Fetch photos
    $photo_sql = "SELECT * FROM report_photos WHERE report_id = ? ORDER BY id";
    $photo_stmt = $conn->prepare($photo_sql);
    $photo_stmt->bind_param('i', $report_id);
    $photo_stmt->execute();
    $photo_result = $photo_stmt->get_result();
    $photos = [];
    while ($row = $photo_result->fetch_assoc()) {
        $photos[] = $row;
    }
    $photo_stmt->close();
    
    // Create PDF
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    // Set document information
    $pdf->SetCreator('IQF Container Loading System');
    $pdf->SetAuthor('System');
    $pdf->SetTitle('IQF Container Loading Report - ' . $report['cntr_number']);
    $pdf->SetSubject('Loading Report');
    
    // Remove default header/footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    
    // Set margins
    $pdf->SetMargins(15, 15, 15);
    $pdf->SetAutoPageBreak(TRUE, 15);
    
    // Add a page
    $pdf->AddPage();
    
    // Title
    $pdf->SetFont('helvetica', 'B', 20);
    $pdf->SetTextColor(30, 58, 95);
    $pdf->Cell(0, 15, 'IQF Container Loading Report', 0, 1, 'L');
    $pdf->Image('Logo.png', 150, 10, 40);
    $pdf->Ln(10);
    
    // Reset text color
    $pdf->SetTextColor(0, 0, 0);
    
    // Section: Client Information
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->SetFillColor(30, 58, 95);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(0, 10, 'Client Information', 0, 1, 'L', true);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Ln(3);
    
    $pdf->Cell(50, 8, 'Client:', 0, 0);
    $pdf->MultiCell(0, 8, $report['client'], 0, 'L');
    $pdf->Cell(50, 8, 'Shipping Date:', 0, 0);
    $pdf->Cell(0, 8, formatDateDisplay($report['shipping_date']), 0, 1);
    $pdf->Ln(5);
    
    // Section: Port Information
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->SetFillColor(30, 58, 95);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(0, 10, 'Port Information', 0, 1, 'L', true);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Ln(3);
    
    $pdf->Cell(50, 8, 'POL (Port of Loading):', 0, 0);
    $pdf->MultiCell(0, 8, $report['pol'], 0, 'L');
    $pdf->Cell(50, 8, 'POD (Port of Discharge):', 0, 0);
    $pdf->MultiCell(0, 8, $report['pod'], 0, 'L');
    $pdf->Ln(5);
    
    // Section: Shipping Details
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->SetFillColor(30, 58, 95);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(0, 10, 'Shipping Details', 0, 1, 'L', true);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Ln(3);
    
    $pdf->Cell(50, 8, 'CNTR #:', 0, 0);
    $pdf->Cell(40, 8, $report['cntr_number'], 0, 0);
    $pdf->Cell(50, 8, 'Temperature:', 0, 0);
    $pdf->Cell(0, 8, $report['temperature'], 0, 1);
    $pdf->Cell(50, 8, 'Cleaning:', 0, 0);
    $pdf->Cell(40, 8, $report['cleaning'] ?: 'N/A', 0, 0);
    $pdf->Cell(50, 8, 'Seal No.:', 0, 0);
    $pdf->Cell(0, 8, $report['seal_number'] ?: 'N/A', 0, 1);
    $pdf->Cell(50, 8, 'Data Logger ID:', 0, 0);
    $pdf->Cell(0, 8, $report['data_logger'] ?: 'N/A', 0, 1);
    $pdf->Cell(50, 8, 'Packing Type:', 0, 0);
    $pdf->Cell(0, 8, $report['packing'] ?: 'N/A', 0, 1);    
    $pdf->Ln(5);
    
    // Section: Product Information
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->SetFillColor(30, 58, 95);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(0, 10, 'Product Information', 0, 1, 'L', true);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Ln(3);
    $pdf->Cell(50, 8, 'Product:', 0, 0);
    $pdf->MultiCell(0, 8, $report['product'], 0, 'L');
    $pdf->Cell(50, 8, 'Brand:', 0, 0);
    $pdf->Cell(40, 8, $report['brand'] ?: 'N/A', 0, 0);
    $pdf->Cell(50, 8, 'Net Weight (KG):', 0, 0);
    $pdf->Cell(0, 8, number_format($report['net_weight']), 0, 1);
    $pdf->Cell(50, 8, 'PO #:', 0, 0);
    $pdf->Cell(0, 8, $report['po_number'] ?: 'N/A', 0, 1);
    $pdf->Cell(50, 8, 'Quantity:', 0, 0);
    $pdf->Cell(0, 8, $report['qty'], 0, 1);
    $pdf->Ln(5);
    
    // Section: Batch Details
    if (!empty($batches)) {
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->SetFillColor(30, 58, 95);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->Cell(0, 10, 'Batch Details', 0, 1, 'L', true);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Ln(3);
        
        // Table header
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->SetFillColor(200, 200, 200);
        $pdf->Cell(15, 8, '#', 1, 0, 'C', true);
        $pdf->Cell(50, 8, 'BATCH #', 1, 0, 'C', true);
        $pdf->Cell(40, 8, 'PRD', 1, 0, 'C', true);
        $pdf->Cell(40, 8, 'BBD', 1, 0, 'C', true);
        $pdf->Cell(35, 8, 'QTY', 1, 1, 'C', true);
        
        // Table rows with text wrapping
        $pdf->SetFont('helvetica', '', 10);
        foreach ($batches as $index => $batch) {
            // Calculate row height based on content
            $batchCode = $batch['batch_code'] ?: '-';
            $numLines = max(1, $pdf->getNumLines($batchCode, 50));
            $rowHeight = max(7, $numLines * 5);
            
            $pdf->Cell(15, $rowHeight, $index + 1, 1, 0, 'C');
            
            // Use MultiCell for batch code to allow wrapping
            $x = $pdf->GetX();
            $y = $pdf->GetY();
            $pdf->MultiCell(50, $rowHeight, $batchCode, 1, 'L', false, 0);
            $pdf->SetXY($x + 50, $y);
            
            $pdf->Cell(40, $rowHeight, formatDateDisplay($batch['prd_date']), 1, 0, 'C');
            $pdf->Cell(40, $rowHeight, formatDateDisplay($batch['bbd_date']), 1, 0, 'C');
            $pdf->Cell(35, $rowHeight, $batch['qty'] ?: '-', 1, 1, 'C');
        }
        $pdf->Ln(5);
    }
    
    // Section: Notes
    if (!empty($report['notes'])) {
        // Check if we need a new page
        if ($pdf->GetY() > 220) {
            $pdf->AddPage();
        }
        
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->SetFillColor(30, 58, 95);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->Cell(0, 10, 'Additional Notes', 0, 1, 'L', true);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', '', 11);
        $pdf->Ln(3);
        
        // Use MultiCell for notes to allow text wrapping
        $pdf->MultiCell(0, 6, $report['notes'], 0, 'L');
        $pdf->Ln(5);
    }
    
    // Section: Photos
    if (!empty($photos)) {
        $pdf->AddPage();
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->SetFillColor(40, 167, 69);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->Cell(0, 10, 'Photos', 0, 1, 'L', true);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Ln(5);
        
        $x = 15;
        $y = $pdf->GetY();
        $count = 0;
        $photoWidth = 85;
        $photoHeight = 60;
        $titleHeight = 8;
        $spacing = 10;
        
        foreach ($photos as $photo) {
            $image_path = __DIR__ . '/../' . $photo['file_path'];
            
            if (file_exists($image_path)) {
                // Check if we need a new row
                if ($count > 0 && $count % 2 == 0) {
                    $y = $pdf->GetY() + $spacing;
                    $x = 15;
                }
                
                // Check if we need a new page
                if ($y > 210) {
                    $pdf->AddPage();
                    $y = 20;
                    $x = 15;
                }
                
                // Add image
                $pdf->Image($image_path, $x, $y, $photoWidth, $photoHeight, '', '', '', true, 150, '', false, false, 1);
                
                // Add title below image with wrapping
                $pdf->SetFont('helvetica', 'I', 9);
                $titleText = $photo['title'] ?: 'Untitled';
                $pdf->SetXY($x, $y + $photoHeight + 2);
                $pdf->MultiCell($photoWidth, 4, $titleText, 0, 'C');
                
                $x += $photoWidth + $spacing;
                $count++;
                
                if ($count % 2 == 0) {
                    $y = $pdf->GetY() + $spacing;
                }
            }
        }
    }
    
    // Output PDF
    $filename =  $report['cntr_number'] . '.pdf';
    $pdf->Output($filename, 'D');
    
} catch (Exception $e) {
    die('Error: ' . $e->getMessage());
} finally {
    closeDBConnection($conn);
}
?>