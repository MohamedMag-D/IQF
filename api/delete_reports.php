<?php
/**
 * Delete Container Loading Report
 * Removes report and associated photos/batches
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
    $report_id = intval($_POST['id'] ?? 0);
    
    if ($report_id <= 0) {
        throw new Exception('Invalid report ID.');
    }
    
    // Start transaction
    $conn->begin_transaction();
    
    // Get photos to delete files
    $photo_sql = "SELECT file_path FROM report_photos WHERE report_id = ?";
    $photo_stmt = $conn->prepare($photo_sql);
    $photo_stmt->bind_param('i', $report_id);
    $photo_stmt->execute();
    $photo_result = $photo_stmt->get_result();
    
    $photos_to_delete = [];
    while ($row = $photo_result->fetch_assoc()) {
        $photos_to_delete[] = $row['file_path'];
    }
    $photo_stmt->close();
    
    // Delete photos from database
    $delete_photos = $conn->prepare("DELETE FROM report_photos WHERE report_id = ?");
    $delete_photos->bind_param('i', $report_id);
    $delete_photos->execute();
    $delete_photos->close();
    
    // Delete batches
    $delete_batches = $conn->prepare("DELETE FROM report_batches WHERE report_id = ?");
    $delete_batches->bind_param('i', $report_id);
    $delete_batches->execute();
    $delete_batches->close();
    
    // Delete main report
    $delete_report = $conn->prepare("DELETE FROM container_reports WHERE id = ?");
    $delete_report->bind_param('i', $report_id);
    
    if (!$delete_report->execute()) {
        throw new Exception('Failed to delete report.');
    }
    
    if ($delete_report->affected_rows === 0) {
        throw new Exception('Report not found.');
    }
    $delete_report->close();
    
    // Commit transaction
    $conn->commit();
    
    // Delete physical photo files
    foreach ($photos_to_delete as $photo_path) {
        $full_path = __DIR__ . '/../' . $photo_path;
        if (file_exists($full_path)) {
            unlink($full_path);
        }
    }
    
    sendJsonResponse(true, 'Report deleted successfully.');
    
} catch (Exception $e) {
    $conn->rollback();
    sendJsonResponse(false, $e->getMessage());
} finally {
    closeDBConnection($conn);
}
?>
