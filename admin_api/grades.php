<?php
require_once __DIR__ . '/../auth/check.php';
require_once __DIR__ . '/../models/Grade.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['error' => 'login_required']);
    exit;
}

$pdo = $GLOBALS['pdo'] ?? null;
if (!$pdo) {
    http_response_code(500);
    echo json_encode(['error' => 'DB not configured']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['assignment_id'])) {
        $assignment_id = (int)$_GET['assignment_id'];
        $grades = Grade::getByAssignment($pdo, $assignment_id);
        echo json_encode(['data' => $grades]);
    } elseif (isset($_GET['student_id'])) {
        $student_id = (int)$_GET['student_id'];
        $grades = Grade::getByStudent($pdo, $student_id);
        echo json_encode(['data' => $grades]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Missing parameter']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'method_not_allowed']);
?>