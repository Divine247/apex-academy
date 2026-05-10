<?php
// Return list of roles for admin UIs
require_once __DIR__ . '/../auth/check.php';
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = $GLOBALS['pdo'] ?? null;
if (!$pdo) { http_response_code(500); echo json_encode(['error'=>'db_missing']); exit; }
if (!is_logged_in()) { http_response_code(401); echo json_encode(['error'=>'login_required']); exit; }
$currentUser = auth_get_current_user($pdo);
if (!$currentUser) { http_response_code(401); echo json_encode(['error'=>'login_required']); exit; }
$roleName = User::roleName($pdo, (int)$currentUser['role_id']);
if ($roleName !== 'Admin') { http_response_code(403); echo json_encode(['error'=>'forbidden']); exit; }
try {
  $stmt = $pdo->query('SELECT id, name FROM roles ORDER BY id');
  $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode(['data'=>$roles]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error'=>'db_error']);
}
