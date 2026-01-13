<?php
/**
 * Launch Backend Handler
 * Updates status to live and returns redirect URL
 */

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$statusFile = __DIR__ . '/status.json';

// Update status to live
$data = [
    'status' => 'live',
    'launched_at' => date('Y-m-d H:i:s')
];

if (file_put_contents($statusFile, json_encode($data, JSON_PRETTY_PRINT))) {
    echo json_encode([
        'success' => true,
        'redirect' => 'index.php',
        'message' => 'Website is now live!'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to update status'
    ]);
}
