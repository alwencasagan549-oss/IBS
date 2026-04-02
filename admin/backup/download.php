<?php
require_once(__DIR__ . '/../../config.php');

// Check if user is logged in and has admin privileges
if (!isset($_SESSION['userdata']) || $_SESSION['userdata']['login_type'] != 1) {
    http_response_code(403);
    exit('Access denied');
}

// Get filename from query parameter
$filename = isset($_GET['file']) ? basename($_GET['file']) : '';

// Handle both potential naming conventions: backup_lms_db_... and backup_ibs_db_...
// Using a flexible regex that handles varying database names
if (empty($filename) || !preg_match('/^backup_.*_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.sql$/', $filename)) {
    http_response_code(400);
    exit('Invalid filename format');
}

$filepath = __DIR__ . '/../../backups/' . $filename;

if (!file_exists($filepath)) {
    http_response_code(404);
    exit('File not found');
}

// Set headers for file download
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filepath));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

// Clear buffer to prevent any accidental output from being included in the backup
if (ob_get_level() > 0) {
    ob_end_clean();
}

// Read and output the file
readfile($filepath);
exit;
?>
