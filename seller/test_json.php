<?php
ini_set('display_errors', 0);
error_reporting(0);

ob_start();
header('Content-Type: application/json');

try {
    // Simple test
    echo json_encode(['success' => true, 'message' => 'Test successful']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

ob_end_clean();
echo json_encode(['success' => true, 'message' => 'Test successful']);
?>