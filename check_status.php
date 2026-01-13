<?php
/**
 * Check Status API
 * Returns current website status for AJAX polling
 */

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

$statusFile = __DIR__ . '/status.json';

if (file_exists($statusFile)) {
    $data = json_decode(file_get_contents($statusFile), true);
    echo json_encode([
        'status' => $data['status'] ?? 'coming_soon',
        'redirect' => $data['status'] === 'live' ? 'index.php' : null
    ]);
} else {
    echo json_encode(['status' => 'coming_soon', 'redirect' => null]);
}
