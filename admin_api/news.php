<?php
// API endpoint for news management
require_once __DIR__ . '/../auth/check.php';
require_once __DIR__ . '/../models/News.php';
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
    $stmt = $pdo->prepare('SELECT n.*, u.name AS author FROM news n LEFT JOIN users u ON n.published_by = u.id WHERE n.id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['data' => $row]);
    exit;
  }

  $page = max(1, (int)($_GET['page'] ?? 1));
  $per = max(1, min(100, (int)($_GET['per_page'] ?? 10)));
  $q = trim($_GET['q'] ?? '');

  $params = [];
  $where = [];
  if ($q !== '') { $where[] = '(n.title LIKE :q OR n.body LIKE :q)'; $params['q'] = "%$q%"; }
  $where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

  $countSql = "SELECT COUNT(*) FROM news n $where_sql";
  $stmt = $pdo->prepare($countSql);
  $stmt->execute($params);
  $total = (int)$stmt->fetchColumn();

  $offset = ($page - 1) * $per;
  $sql = "SELECT n.*, u.name AS author FROM news n LEFT JOIN users u ON n.published_by = u.id $where_sql ORDER BY n.published_at DESC LIMIT :l OFFSET :o";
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
    $title = trim($input['title'] ?? '');
    $body = trim($input['body'] ?? '');
    if (!$title || !$body) { http_response_code(400); echo json_encode(['error' => 'invalid_input']); exit; }
    try {
      $id = News::create($pdo, $title, $body, (int)$currentUser['id']);
       require_once __DIR__ . '/../models/Activity.php';
        Activity::log(
            $pdo, 
            $currentUser['id'], 
            $currentUser['name'], 
            'publish', 
            "Published news: {$title}",
            'news',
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
    $title = trim($input['title'] ?? '');
    $body = trim($input['body'] ?? '');
    if (!$id || !$title || !$body) { 
        http_response_code(400); 
        echo json_encode(['error' => 'invalid_input']); 
        exit; 
    }
    try {
        $stmt = $pdo->prepare('UPDATE news SET title = :title, body = :body WHERE id = :id');
        $stmt->execute(['title' => $title, 'body' => $body, 'id' => $id]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'db_error', 'msg' => $e->getMessage()]);
    }
    exit;
}
  if ($action === 'delete') {
    $id = (int)($input['id'] ?? 0);
    if (!$id) { http_response_code(400); echo json_encode(['error' => 'invalid_id']); exit; }
    try {
      News::delete($pdo, $id);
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
