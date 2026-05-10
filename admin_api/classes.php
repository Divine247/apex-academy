<?php
// API endpoint for classes management
require_once __DIR__ . '/../auth/check.php';
require_once __DIR__ . '/../models/SchoolClass.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');
// API endpoints should return JSON errors instead of redirects for XHR
if (!is_logged_in()) {
  http_response_code(401);
  echo json_encode(['error' => 'login_required']);
  exit;
}
$currentUser = auth_get_current_user($pdo);
if (!$currentUser) {
  http_response_code(401);
  echo json_encode(['error' => 'login_required']);
  exit;
}
$roleName = User::roleName($pdo, (int)$currentUser['role_id']);
if ($roleName !== 'Admin') {
  http_response_code(403);
  echo json_encode(['error' => 'forbidden']);
  exit;
}
$method = $_SERVER['REQUEST_METHOD'];
$pdo = $GLOBALS['pdo'] ?? null;
if (!$pdo) {
  http_response_code(500);
  echo json_encode(['error' => 'DB not configured']);
  exit;
}

if ($method === 'GET') {
  if (isset($_GET['id']) && (int)$_GET['id'] > 0) {
    $id = (int)$_GET['id'];
    $row = SchoolClass::find($pdo, $id);
    echo json_encode(['data' => $row]);
    exit;
  }

  $page = max(1, (int)($_GET['page'] ?? 1));
  $per = max(1, min(100, (int)($_GET['per_page'] ?? 10)));
  $q = trim($_GET['q'] ?? '');

  $params = [];
  $where = [];
  if ($q !== '') {
    $where[] = '(name LIKE :q OR description LIKE :q)';
    $params['q'] = "%$q%";
  }
  $where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

  $countSql = "SELECT COUNT(*) FROM classes $where_sql";
  $stmt = $pdo->prepare($countSql);
  $stmt->execute($params);
  $total = (int)$stmt->fetchColumn();

  $offset = ($page - 1) * $per;
  $sql = "SELECT * FROM classes $where_sql ORDER BY id DESC LIMIT :l OFFSET :o";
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
    $name = trim($input['name'] ?? '');
    $description = trim($input['description'] ?? '');
    
    if (!$name) { 
        http_response_code(400); 
        echo json_encode(['error' => 'invalid_input', 'msg' => 'Class name is required']); 
        exit; 
    }
    
    try {
        $id = SchoolClass::create($pdo, $name, $description);
          require_once __DIR__ . '/../models/Activity.php';
        Activity::log(
            $pdo, 
            $currentUser['id'], 
            $currentUser['name'], 
            'create', 
            "Created new class: {$name}",
            'class',
            $id
        );
        echo json_encode(['success' => true, 'id' => $id]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'error' => 'db_error', 
            'msg' => $e->getMessage(),
            'code' => $e->getCode()
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'error' => 'db_error', 
            'msg' => $e->getMessage()
        ]);
    }
    exit;
}
  if ($action === 'update') {
    $id = (int)($input['id'] ?? 0);
    $name = trim($input['name'] ?? '');
    $description = trim($input['description'] ?? '');
    if (!$id || !$name) { http_response_code(400); echo json_encode(['error' => 'invalid_input']); exit; }
    try {
      SchoolClass::update($pdo, $id, $name, $description);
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
      SchoolClass::delete($pdo, $id);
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
