<?php
// API endpoint for subjects management
require_once __DIR__ . '/../auth/check.php';
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');
if (!is_logged_in()) { http_response_code(401); echo json_encode(['error' => 'login_required']); exit; }
$currentUser = auth_get_current_user($pdo);
if (!$currentUser) { http_response_code(401); echo json_encode(['error' => 'login_required']); exit; }
$roleName = User::roleName($pdo, (int)$currentUser['role_id']);
if ($roleName !== 'Admin') { http_response_code(403); echo json_encode(['error' => 'forbidden']); exit; }
$method = $_SERVER['REQUEST_METHOD'];
$pdo = $GLOBALS['pdo'] ?? null;
if (!$pdo) { http_response_code(500); echo json_encode(['error' => 'DB not configured']); exit; }

if ($method === 'GET') {
  if (isset($_GET['id']) && (int)$_GET['id'] > 0) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM subjects WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['data' => $row]);
    exit;
  }

  $page = max(1, (int)($_GET['page'] ?? 1));
  $per = max(1, min(100, (int)($_GET['per_page'] ?? 10)));
  $q = trim($_GET['q'] ?? '');
  $class_id = isset($_GET['class_id']) && $_GET['class_id'] !== '' ? (int)$_GET['class_id'] : null;

  $params = [];
  $where = [];
  if ($q !== '') { $where[] = '(s.code LIKE :q OR s.title LIKE :q OR s.description LIKE :q)'; $params['q'] = "%$q%"; }
  if ($class_id !== null) { $where[] = 's.class_id = :class_id'; $params['class_id'] = $class_id; }
  $where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

  $countSql = "SELECT COUNT(*) FROM subjects s $where_sql";
  $stmt = $pdo->prepare($countSql);
  $stmt->execute($params);
  $total = (int)$stmt->fetchColumn();

  $offset = ($page - 1) * $per;
  $sql = "SELECT s.*, c.name AS class_name FROM subjects s LEFT JOIN classes c ON s.class_id = c.id $where_sql ORDER BY s.id DESC LIMIT :l OFFSET :o";
  $stmt = $pdo->prepare($sql);
  foreach ($params as $k => $v) $stmt->bindValue(":$k", $v);
  $stmt->bindValue(':l', (int)$per, PDO::PARAM_INT);
  $stmt->bindValue(':o', (int)$offset, PDO::PARAM_INT);
  $stmt->execute();
  $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['data' => $data, 'total' => $total, 'page' => $page, 'per_page' => $per]);
  exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
if ($method === 'POST') {
  $action = $input['action'] ?? '';
  if ($action === 'create') {
    $code = trim($input['code'] ?? '');
    $title = trim($input['title'] ?? '');
    $class_id = isset($input['class_id']) && $input['class_id'] !== '' ? (int)$input['class_id'] : null;
    $description = trim($input['description'] ?? '');
    if (!$code || !$title) { http_response_code(400); echo json_encode(['error' => 'invalid_input']); exit; }
    try {
      $id = Subject::create($pdo, $code, $title, $class_id, $description);
        require_once __DIR__ . '/../models/Activity.php';
        Activity::log(
            $pdo, 
            $currentUser['id'], 
            $currentUser['name'], 
            'create', 
            "Added new subject: {$title} ({$code})",
            'subject',
            $id
        );
      echo json_encode(['success' => true, 'id' => $id]);
    } catch (Exception $e) {
      http_response_code(500);
      echo json_encode(['error' => 'db_error', 'msg' => $e->getMessage()]);
    }
    exit;
  }
  if ($action === 'update') {
    $id = (int)($input['id'] ?? 0);
    $code = trim($input['code'] ?? '');
    $title = trim($input['title'] ?? '');
    $class_id = isset($input['class_id']) && $input['class_id'] !== '' ? (int)$input['class_id'] : null;
    $description = trim($input['description'] ?? '');
    if (!$id || !$code || !$title) { http_response_code(400); echo json_encode(['error' => 'invalid_input']); exit; }
    try {
      Subject::update($pdo, $id, $code, $title, $class_id, $description);
      echo json_encode(['success' => true]);
    } catch (Exception $e) {
      http_response_code(500);
      echo json_encode(['error' => 'db_error']);
    }
    exit;
  }
  if ($action === 'delete') {
    $id = (int)($input['id'] ?? 0);
    if (!$id) { http_response_code(400); echo json_encode(['error' => 'invalid_id']); exit; }
    try {
      Subject::delete($pdo, $id);
      echo json_encode(['success' => true]);
    } catch (Exception $e) {
      http_response_code(500);
      echo json_encode(['error' => 'db_error']);
    }
    exit;
  }
}

http_response_code(405);
echo json_encode(['error' => 'method_not_allowed']);
