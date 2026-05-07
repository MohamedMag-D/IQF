<?php
/**
 * View Container Loading Report Details
 * Responsive print layout with text wrapping
 */

require_once 'config/database.php';

$report_id = intval($_GET['id'] ?? 0);
$print_mode = isset($_GET['print']) && $_GET['print'] == '1';

if ($report_id <= 0) {
    die('Invalid report ID.');
}

$conn = getDBConnection();
if (!$conn) {
    die('Database connection failed.');
}

// Fetch report
$sql = "SELECT * FROM container_reports WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $report_id);
$stmt->execute();
$result = $stmt->get_result();
$report = $result->fetch_assoc();
$stmt->close();

if (!$report) {
    die('Report not found.');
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

closeDBConnection($conn);

/**
 * Format date from YYYY-MM-DD to DD / MM / YYYY
 */
function formatDateDisplay($dateStr) {
    if (empty($dateStr)) return '-';
    $parts = explode('-', $dateStr);
    if (count($parts) !== 3) return $dateStr;
    return $parts[2] . ' / ' . $parts[1] . ' / ' . $parts[0];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Report - <?php echo htmlspecialchars($report['cntr_number']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1e3a5f;
            --secondary-color: #2c5282;
        }
        
        body {
            background-color: #e9ecef;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .report-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }
        
        .card-header {
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }
        
        .data-label {
            font-weight: 600;
            color: #495057;
            min-width: 140px;
            display: inline-block;
        }
        
        .data-value {
            word-wrap: break-word;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        
        .data-row {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .data-row:last-child {
            border-bottom: none;
        }
        
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .photo-item {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            background: white;
        }
        
        .photo-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        
        .photo-item .photo-title {
            padding: 10px;
            text-align: center;
            font-size: 0.9rem;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
            word-wrap: break-word;
        }
        
        .table-print {
            width: 100%;
        }
        
        .table-print th,
        .table-print td {
            padding: 10px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: normal;
        }
        
        .notes-content {
            white-space: pre-wrap;
            word-wrap: break-word;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            max-width: 100%;
        }
        
        /* Print Styles */
        @media print {
            body {
                background: white !important;
                font-size: 11pt;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .no-print {
                display: none !important;
            }
            
            .container {
                max-width: 100% !important;
                padding: 0 !important;
            }
            
            .report-header {
                background: var(--primary-color) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                padding: 15px !important;
                margin-bottom: 15px !important;
            }
            
            .card {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
                margin-bottom: 10px !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }
            
            .card-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                padding: 8px 15px !important;
            }
            
            .card-body {
                padding: 10px 15px !important;
            }
            
            /* Table styles for print */
            table {
                width: 100% !important;
                border-collapse: collapse !important;
                table-layout: auto !important;
            }
            
            th, td {
                border: 1px solid #333 !important;
                padding: 6px 8px !important;
                text-align: left !important;
                vertical-align: top !important;
                word-wrap: break-word !important;
                overflow-wrap: break-word !important;
                white-space: normal !important;
            }
            
            thead th {
                background-color: #333 !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            
            /* Photo grid for print */
            .photo-grid {
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 10px !important;
            }
            
            .photo-item {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            
            .photo-item img {
                height: 140px !important;
                object-fit: contain !important;
            }
            
            /* Notes section */
            .notes-content {
                white-space: pre-wrap !important;
                word-wrap: break-word !important;
                page-break-inside: avoid;
            }
            
            /* Data layout */
            .data-row {
                display: flex;
                flex-wrap: wrap;
            }
            
            .data-label {
                flex: 0 0 140px;
            }
            
            .data-value {
                flex: 1;
                min-width: 0;
            }
            
            /* Badges */
            .badge {
                border: 1px solid #333 !important;
                padding: 2px 8px !important;
            }
            
            .bg-info {
                background-color: #17a2b8 !important;
            }
            
            .bg-warning {
                background-color: #ffc107 !important;
                color: #000 !important;
            }
            
            .bg-primary {
                background-color: var(--primary-color) !important;
            }
            
            .bg-success {
                background-color: #28a745 !important;
            }
            
            .bg-secondary {
                background-color: #6c757d !important;
            }
            
            /* Page breaks */
            .page-break {
                break-before: page;
                page-break-before: always;
            }
            
            /* Row layout */
            .row {
                display: flex !important;
                flex-wrap: wrap !important;
            }
            
            .col-md-3 { width: 25% !important; }
            .col-md-4 { width: 33.333% !important; }
            .col-md-6 { width: 50% !important; }
        }
    </style>
</head>
<body <?php if ($print_mode) echo 'onload="window.print();"'; ?>>
    <div class="container py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h1 class="h3">
                <i class="bi bi-file-text me-2"></i>IQF Container Loading Report
            </h1>
            <div>
                <a href="api/export_pdf.php?id=<?php echo $report_id; ?>" class="btn btn-success me-2">
                    <i class="bi bi-file-pdf me-1"></i>Export PDF
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Form
                </a>
            </div>
        </div>

        <!-- Print Header -->
        <div class="report-header text-center">
            <h2 class="mb-1">IQF Container Loading Report</h2>
            <p class="mb-0">CNTR #: <?php echo htmlspecialchars($report['cntr_number']); ?></p>
        </div>

        <!-- Client Information -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Client Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="data-row">
                            <span class="data-label">Client:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['client']); ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="data-row">
                            <span class="data-label">Shipping Date:</span>
                            <span class="data-value"><?php echo formatDateDisplay($report['shipping_date']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Port Information -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Port Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="data-row">
                            <span class="data-label">POL:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['pol']); ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="data-row">
                            <span class="data-label">POD:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['pod']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipping Details -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-truck me-2"></i>Shipping Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="data-row">
                            <span class="data-label">CNTR #:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['cntr_number']); ?></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="data-row">
                            <span class="data-label">Temperature:</span>
                            <span class="data-value">
                                <span class="badge <?php echo $report['temperature'] === 'Frozen' ? 'bg-info' : 'bg-warning'; ?>">
                                    <?php echo htmlspecialchars($report['temperature']); ?>
                                </span>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="data-row">
                            <span class="data-label">Cleaning:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['cleaning'] ?: 'N/A'); ?></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="data-row">
                            <span class="data-label">Seal No.:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['seal_number'] ?: 'N/A'); ?></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="data-row">
                            <span class="data-label">Data Logger ID:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['data_logger'] ?: 'N/A'); ?></span>
                        </div>
                    </div><div class="col-md-3">
                        <div class="data-row">
                            <span class="data-label">Packing Type:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['packing'] ?: 'N/A'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Information -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-box me-2"></i>Product Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="data-row">
                            <span class="data-label">Product:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['product']); ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="data-row">
                            <span class="data-label">Brand:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['brand'] ?: 'N/A'); ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="data-row">
                            <span class="data-label">PO #:</span>
                            <span class="data-value"><?php echo htmlspecialchars($report['po_number'] ?: 'N/A'); ?></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="data-row">
                            <span class="data-label">Net Weight:</span>
                            <span class="data-value"><?php echo number_format($report['net_weight']); ?> KG</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="data-row">
                            <span class="data-label">Quantity:</span>
                            <span class="data-value"><?php echo intval($report['qty']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Batch Details -->
        <?php if (!empty($batches)): ?>
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-list-ol me-2"></i>Lot Number Details</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-print">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Lot Number #</th>
                                <th>PRD (Production Date)</th>
                                <th>BBD (Best Before Date)</th>
                                <th style="width: 80px;">QTY</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($batches as $index => $batch): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($batch['batch_code'] ?: '-'); ?></td>
                                <td><?php echo formatDateDisplay($batch['prd_date']); ?></td>
                                <td><?php echo formatDateDisplay($batch['bbd_date']); ?></td>
                                <td><?php echo intval($batch['qty']) ?: '-'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Notes -->
        <?php if (!empty($report['notes'])): ?>
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-journal-text me-2"></i>Additional Notes</h5>
            </div>
            <div class="card-body">
                <div class="notes-content"><?php echo htmlspecialchars($report['notes']); ?></div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Photos -->
        <?php if (!empty($photos)): ?>
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-camera me-2"></i>Photos</h5>
            </div>
            <div class="card-body">
                <div class="photo-grid">
                    <?php foreach ($photos as $photo): ?>
                    <div class="photo-item">
                        <img src="<?php echo htmlspecialchars($photo['file_path']); ?>" 
                             alt="<?php echo htmlspecialchars($photo['title'] ?: 'Photo'); ?>">
                        <div class="photo-title">
                            <?php echo htmlspecialchars($photo['title'] ?: 'Untitled'); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Footer Info -->
        <div class="text-muted text-center mt-3 form-control">
            <small>Made By Mohamed Magdy</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>