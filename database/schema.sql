-- ============================================
-- Container Loading Report Database Schema
-- For MySQL / XAMPP (localhost)
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS iqf_loading_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE iqf_loading_db;

-- ============================================
-- Main Container Reports Table
-- ============================================
CREATE TABLE IF NOT EXISTS container_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client VARCHAR(255) NOT NULL,
    shipping_date DATE NOT NULL,
    pol VARCHAR(255) NOT NULL COMMENT 'Port of Loading',
    pod VARCHAR(255) NOT NULL COMMENT 'Port of Discharge',
    cleaning VARCHAR(50) DEFAULT NULL,
    temperature ENUM('Ambient', 'Frozen') NOT NULL,
    cntr_number VARCHAR(100) NOT NULL COMMENT 'Container Number',
    seal_number VARCHAR(100) DEFAULT NULL,
    data_logger VARCHAR(100) DEFAULT NULL,
    packing ENUM('Carton', 'Carton/Pallet', 'Drum/Pallet', 'Pails/Pallet') NOT NULL,
    product VARCHAR(255) NOT NULL,
    po_number VARCHAR(100) DEFAULT NULL COMMENT 'Purchase Order Number',
    lot_number VARCHAR(100) DEFAULT NULL,
    net_weight DECIMAL(12, 2) NOT NULL COMMENT 'Net Weight in kg',
    qty INT NOT NULL COMMENT 'Quantity',
    brand VARCHAR(255) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_client (client),
    INDEX idx_shipping_date (shipping_date),
    INDEX idx_cntr_number (cntr_number),
    INDEX idx_temperature (temperature),
    INDEX idx_po_number (po_number),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Batch/Can Code Details Table
-- Dates stored as DATE type in YYYY-MM-DD format
-- ============================================
CREATE TABLE IF NOT EXISTS report_batches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    batch_code VARCHAR(255) DEFAULT NULL COMMENT 'Can Code or Batch Number',
    prd_date DATE DEFAULT NULL COMMENT 'Production Date',
    bbd_date DATE DEFAULT NULL COMMENT 'Best Before Date',
    qty INT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (report_id) REFERENCES container_reports(id) ON DELETE CASCADE,
    INDEX idx_report_id (report_id),
    INDEX idx_batch_code (batch_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Report Photos Table
-- ============================================
CREATE TABLE IF NOT EXISTS report_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    file_path VARCHAR(500) NOT NULL COMMENT 'Relative path to uploaded photo',
    title VARCHAR(255) DEFAULT NULL COMMENT 'Photo title/caption',
    uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (report_id) REFERENCES container_reports(id) ON DELETE CASCADE,
    INDEX idx_report_id (report_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Sample Data (Optional - Comment out if not needed)
-- ============================================
/*
INSERT INTO container_reports (
    client, shipping_date, pol, pod, cleaning, temperature,
    cntr_number, seal_number, product, po_number, lot_number,
    net_weight, qty, brand, notes
) VALUES (
    'ABC Trading Co.', '2024-01-15', 'Alexandria, Egypt', 'Rotterdam, Netherlands',
    'Yes', 'Frozen', 'CSNU 699956/7', 'DL-2024-001',
    'Frozen Vegetables', 'PO-2024-0123', 'LOT-A123',
    25000.50, 500, 'FreshFarm', 'Handle with care. Temperature sensitive cargo.'
);

INSERT INTO report_batches (report_id, batch_code, prd_date, bbd_date, qty) VALUES
(1, 'CAN-001-A', '2024-01-01', '2025-01-01', 100),
(1, 'CAN-001-B', '2024-01-02', '2025-01-02', 150),
(1, 'CAN-001-C', '2024-01-03', '2025-01-03', 250);
*/