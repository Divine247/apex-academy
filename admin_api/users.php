<?php
// API endpoint for admin user management
require_once __DIR__ . '/../auth/check.php';
require_once __DIR__ . '/../models/User.php';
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
  // If an id is provided, return a single user
  if (isset($_GET['id']) && (int)$_GET['id'] > 0) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare('SELECT u.id, u.name, u.email, u.role_id, r.name AS role_name, u.created_at FROM users u LEFT JOIN roles r ON u.role_id = r.id WHERE u.id = :id LIMIT 1');
    $stmt->execute(['id'=>$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['data'=>$row]);
    exit;
  }

  $page = max(1, (int)($_GET['page'] ?? 1));
  $per = max(1, min(100, (int)($_GET['per_page'] ?? 10)));
  $q = trim($_GET['q'] ?? '');
  $role = isset($_GET['role']) && $_GET['role'] !== '' ? (int)$_GET['role'] : null;

  $params = [];
  $where = [];
  if ($q !== '') {
    $where[] = '(u.name LIKE :q OR u.email LIKE :q)';
    $params['q'] = "%$q%";
  }
  if ($role !== null) {
    $where[] = 'u.role_id = :role';
    $params['role'] = $role;
  }
  $where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

  // count
  $countSql = "SELECT COUNT(*) FROM users u LEFT JOIN roles r ON u.role_id = r.id $where_sql";
  $stmt = $pdo->prepare($countSql);
  $stmt->execute($params);
  $total = (int)$stmt->fetchColumn();

  $offset = ($page - 1) * $per;
  $sql = "SELECT u.id, u.name, u.email, u.role_id, r.name AS role_name, u.created_at FROM users u LEFT JOIN roles r ON u.role_id = r.id $where_sql ORDER BY u.id DESC LIMIT :l OFFSET :o";
  $stmt = $pdo->prepare($sql);
  foreach ($params as $k=>$v) $stmt->bindValue(":$k", $v);
  $stmt->bindValue(':l', (int)$per, PDO::PARAM_INT);
  $stmt->bindValue(':o', (int)$offset, PDO::PARAM_INT);
  $stmt->execute();
  $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['data' => $data, 'total' => $total, 'page' => $page, 'per_page' => $per]);
  exit;
}

// Accept JSON payloads for POST
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
if ($method === 'POST') {
  $action = $input['action'] ?? '';
  if ($action === 'create') {
    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    $role_id = isset($input['role_id']) ? (int)$input['role_id'] : 0;
    $errors = [];
    if (!$name) $errors['name'] = 'required';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'invalid';
    if (!$password) $errors['password'] = 'required';
    if (!$role_id) $errors['role_id'] = 'required';
    if ($errors) {
      http_response_code(400);
      echo json_encode(['error' => 'invalid_input', 'fields' => $errors]);
      exit;
    }
    try {
  $id = User::create($pdo, $name, $email, $password, $role_id);
  
  // Log activity
  require_once __DIR__ . '/../models/Activity.php';
  $roleName = User::roleName($pdo, $role_id);
  Activity::log(
      $pdo, 
      (int)$currentUser['id'], 
      $currentUser['name'], 
      'create', 
      "Added new {$roleName}: {$name}",
      'user',
      $id
  );
  
  echo json_encode(['success' => true, 'id' => $id]);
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
  // Get user info before deleting for the log
  $userStmt = $pdo->prepare('SELECT name FROM users WHERE id = :id');
  $userStmt->execute(['id' => $id]);
  $user = $userStmt->fetch();
  
  $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
  $stmt->execute(['id' => $id]);
  
  // Log activity
  if ($user) {
      require_once __DIR__ . '/../models/Activity.php';
      Activity::log(
          $pdo, 
          (int)$currentUser['id'], 
          $currentUser['name'], 
          'delete', 
          "Deleted user: {$user['name']}",
          'user',
          $id
      );
  }
  
  echo json_encode(['success' => true]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => 'db_error']);
}
    exit;
  }
 if ($action === 'update') {
    $id = (int)($input['id'] ?? 0);
    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $role_id = (int)($input['role_id'] ?? 0);
    $password = $input['password'] ?? '';
    
    if (!$id || !$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$role_id) {
        http_response_code(400);
        echo json_encode(['error'=>'invalid_input']);
        exit;
    }
    
    try {
        // Check if email already exists for another user
        $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id');
        $checkStmt->execute(['email' => $email, 'id' => $id]);
        if ($checkStmt->fetch()) {
            http_response_code(400);
            echo json_encode(['error' => 'email_exists']);
            exit;
        }
        
      // If password is provided, update it too
if (!empty($password)) {
    if (strlen($password) < 6) {
        http_response_code(400);
        echo json_encode(['error' => 'password_too_short']);
        exit;
    }
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET name = :name, email = :email, role_id = :role, password = :password WHERE id = :id');
    $stmt->execute([
        'name' => $name, 
        'email' => $email, 
        'role' => $role_id, 
        'password' => $hashed_password,
        'id' => $id
    ]);
} else {
    // Update without changing password
    $stmt = $pdo->prepare('UPDATE users SET name = :name, email = :email, role_id = :role WHERE id = :id');
    $stmt->execute(['name' => $name, 'email' => $email, 'role' => $role_id, 'id' => $id]);
}

// Log activity
require_once __DIR__ . '/../models/Activity.php';
Activity::log(
    $pdo, 
    (int)$currentUser['id'], 
    $currentUser['name'], 
    'update', 
    "Updated user: {$name}",
    'user',
    $id
);

echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'db_error', 'msg' => $e->getMessage()]);
    }
    exit;
}
}

http_response_code(405);
echo json_encode(['error' => 'method_not_allowed']);
