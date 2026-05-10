<?php
// Local fallback endpoint for admissions form submissions.
// Saves submitted form data to scripts/applications.json and returns a JSON response.

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$data = $_POST;
if (empty($data)) {
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $data = $decoded;
    }
}

// Simple sanitization / trimming
$sanitized = [];
foreach ($data as $k => $v) {
    if (is_array($v)) {
        $sanitized[$k] = array_map('trim', $v);
    } else {
        $sanitized[$k] = trim((string)$v);
    }
}

try {
    $applicationRef = 'APP-' . time() . '-' . random_int(100, 9999);
} catch (Exception $e) {
    $applicationRef = 'APP-' . time() . '-' . rand(100, 9999);
}

$entry = [
    'ref' => $applicationRef,
    'data' => $sanitized,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
    'ts' => date('c')
];

$file = __DIR__ . '/applications.json';
$existing = [];
if (file_exists($file)) {
    $contents = file_get_contents($file);
    $decoded = json_decode($contents, true);
    if (is_array($decoded)) $existing = $decoded;
}

$existing[] = $entry;

if (file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to save application']);
    exit;
}

echo json_encode(['success' => true, 'ref' => $applicationRef]);
