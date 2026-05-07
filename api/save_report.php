<?php
/**
 * Save Container Loading Report
 * Handles form submission and file uploads
 */

require_once '../config/database.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(false, 'Invalid request method.');
}

// Get database connection
$conn = getDBConnection();
if (!$conn) {
    sendJsonResponse(false, 'Database connection failed.');
}

try {
    // Start transaction
    $conn->begin_transaction();
    
    // Sanitize and collect form data
    $client = sanitizeInput($conn, $_POST['client'] ?? '');
    $shipping_date = sanitizeInput($conn, $_POST['shipping_date'] ?? '');
    $pol = sanitizeInput($conn, $_POST['pol'] ?? '');
    $pod = sanitizeInput($conn, $_POST['pod'] ?? '');
    $cleaning = sanitizeInput($conn, $_POST['cleaning'] ?? '');
    $temperature = sanitizeInput($conn, $_POST['temperature'] ?? '');
    $cntr_number = sanitizeInput($conn, $_POST['cntr_number'] ?? '');
    $seal_number = sanitizeInput($conn, $_POST['seal_number'] ?? '');
    $data_logger = sanitizeInput($conn, $_POST['data_logger'] ?? '');
    $packing = sanitizeInput($conn, $_POST['packing'] ?? '');
    $product = sanitizeInput($conn, $_POST['product'] ?? '');
    $po_number = sanitizeInput($conn, $_POST['po_number'] ?? '');
    $lot_number = sanitizeInput($conn, $_POST['lot_number'] ?? '');
    $net_weight = floatval($_POST['net_weight'] ?? 0);
    $qty = intval($_POST['qty'] ?? 0);
    $brand = sanitizeInput($conn, $_POST['brand'] ?? '');
    $notes = sanitizeInput($conn, $_POST['notes'] ?? '');
    
    // Validate required fields
    if (empty($client) || empty($shipping_date) || empty($pol) || empty($pod) || 
        empty($temperature) || empty($cntr_number) || empty($product) ||
        $net_weight <= 0 || $qty <= 0) {
        throw new Exception('Please fill in all required fields.');
    }
    
    // Insert main report
    $sql = "INSERT INTO container_reports (
        client, shipping_date, pol, pod, cleaning, temperature,
        cntr_number, seal_number, data_logger, packing, product, po_number, lot_number,
        net_weight, qty, brand, notes, created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $stmt->bind_param(
        'sssssssssssssdiss',
        $client, $shipping_date, $pol, $pod, $cleaning, $temperature,
        $cntr_number, $seal_number, $data_logger, $packing, $product, $po_number, $lot_number,
        $net_weight, $qty, $brand, $notes
    );

    
    if (!$stmt->execute()) {
        throw new Exception('Failed to save report: ' . $stmt->error);
    }
    
    $report_id = $conn->insert_id;
    $stmt->close();
    
    // Save batch data
    $batch_data = json_decode($_POST['batch_data'] ?? '[]', true);
    if (!empty($batch_data)) {
        $batch_sql = "INSERT INTO report_batches (report_id, batch_code, prd_date, bbd_date, qty) VALUES (?, ?, ?, ?, ?)";
        $batch_stmt = $conn->prepare($batch_sql);
        
        if (!$batch_stmt) {
            throw new Exception('Failed to prepare batch statement: ' . $conn->error);
        }
        
        foreach ($batch_data as $batch) {
            $batch_code = sanitizeInput($conn, $batch['code'] ?? '');
            $prd_date = !empty($batch['prd']) ? $batch['prd'] : null;
            $bbd_date = !empty($batch['bbd']) ? $batch['bbd'] : null;
            $batch_qty = intval($batch['qty'] ?? 0);
            
            if (!empty($batch_code) || !empty($prd_date) || !empty($bbd_date) || $batch_qty > 0) {
                $batch_stmt->bind_param('isssi', $report_id, $batch_code, $prd_date, $bbd_date, $batch_qty);
                $batch_stmt->execute();
            }
        }
        $batch_stmt->close();
    }
    
    // Handle photo uploads
    if (isset($_FILES['photos']) && !empty($_FILES['photos']['name'][0])) {
        $photo_titles = $_POST['photo_titles'] ?? [];
        $photo_sql = "INSERT INTO report_photos (report_id, file_path, title, uploaded_at) VALUES (?, ?, ?, NOW())";
        $photo_stmt = $conn->prepare($photo_sql);
        
        if (!$photo_stmt) {
            throw new Exception('Failed to prepare photo statement: ' . $conn->error);
        }
        
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 10 * 1024 * 1024; // 10MB
        
        foreach ($_FILES['photos']['name'] as $key => $filename) {
            if ($_FILES['photos']['error'][$key] !== UPLOAD_ERR_OK) {
                continue;
            }
            
            $file_type = $_FILES['photos']['type'][$key];
            $file_size = $_FILES['photos']['size'][$key];
            $tmp_name = $_FILES['photos']['tmp_name'][$key];
            
            // Validate file type
            if (!in_array($file_type, $allowed_types)) {
                continue;
            }
            
            // Validate file size
            if ($file_size > $max_size) {
                continue;
            }
            
            // Generate unique filename
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $new_filename = 'report_' . $report_id . '_' . uniqid() . '.' . $extension;
            $upload_path = UPLOAD_DIR . $new_filename;
            
            // Move uploaded file
            if (move_uploaded_file($tmp_name, $upload_path)) {
                $relative_path = 'uploads/photos/' . $new_filename;
                $title = sanitizeInput($conn, $photo_titles[$key] ?? '');
                
                $photo_stmt->bind_param('iss', $report_id, $relative_path, $title);
                $photo_stmt->execute();
            }
        }
        $photo_stmt->close();
    }
    
    // Commit transaction
    $conn->commit();
    
    sendJsonResponse(true, 'Report saved successfully.', ['id' => $report_id]);
    
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    sendJsonResponse(false, $e->getMessage());
} finally {
    closeDBConnection($conn);
}
?>
