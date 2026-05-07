<?php
/**
 * TCPDF Placeholder
 * 
 * IMPORTANT: You need to download the actual TCPDF library!
 * 
 * Installation Instructions:
 * 1. Download TCPDF from: https://github.com/tecnickcom/TCPDF/releases
 * 2. Extract the archive
 * 3. Replace this entire 'vendor/tcpdf' folder with the extracted TCPDF folder
 * 4. Make sure the main tcpdf.php file is at: vendor/tcpdf/tcpdf.php
 * 
 * Alternative using Composer:
 * Run: composer require tecnickcom/tcpdf
 * Then update the require path in api/export_pdf.php to:
 * require_once '../vendor/autoload.php';
 */

// Check if TCPDF is properly installed
if (!class_exists('TCPDF')) {
    die('
        <h1>TCPDF Library Not Installed</h1>
        <p>Please download and install TCPDF library:</p>
        <ol>
            <li>Download from: <a href="https://github.com/tecnickcom/TCPDF/releases">https://github.com/tecnickcom/TCPDF/releases</a></li>
            <li>Extract the archive</li>
            <li>Replace the <code>vendor/tcpdf</code> folder with the extracted TCPDF folder</li>
        </ol>
        <p>Or use Composer: <code>composer require tecnickcom/tcpdf</code></p>
    ');
}
?>
