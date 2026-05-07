<?php
/**
 * Get All Container Loading Reports
 * Returns JSON list of reports including PO number
 */

require_once '../config/database.php';

// Get database connection
$conn = getDBConnection();
if (!$conn) {
    sendJsonResponse(false, 'Database connection failed.');
}

try {
    $sql = "SELECT id, client, cntr_number, product, po_number, shipping_date, temperature, 
            DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as created_at 
            FROM container_reports 
            ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception('Failed to fetch reports: ' . $conn->error);
    }
    
    $reports = [];
    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
    }
    
    sendJsonResponse(true, 'Reports loaded successfully.', $reports);
    
} catch (Exception $e) {
    sendJsonResponse(false, $e->getMessage());
} finally {
    closeDBConnection($conn);
}
?>