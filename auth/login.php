<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (isset($_SESSION['user_id'])) {
        // Already logged in - figure out where to go
        $userId = (int)$_SESSION['user_id'];
        $stmt = $pdo->prepare("SELECT r.name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?");
        $stmt->execute([$userId]);
        $role = $stmt->fetchColumn();
        
        $dashboards = [
            'Admin' => '../admin_dashboard.php',
            'Teacher' => '../teacher_dashboard.php',
            'Parent' => '../parent_dashboard.php',
            'Student' => '../student_dashboard.php'
        ];
        
        if (isset($dashboards[$role])) {
            header('Location: ' . $dashboards[$role]);
        } else {
            header('Location: ../login.php');
        }
        exit;
    }
    header('Location: ../login.php');
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    header('Location: ../login.php?error=invalid_input');
    exit;
}

$user = User::findByEmail($pdo, $email);
if (!$user) {
    header('Location: ../login.php?error=invalid');
    exit;
}

if (!password_verify($password, $user['password'])) {
    header('Location: ../login.php?error=invalid');
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['role_id'] = $user['role_id'];

// Get role name for redirect
$roleName = User::roleName($pdo, (int)$user['role_id']);

// Direct redirect to dashboard
$dashboards = [
    'Admin' => '../admin_dashboard.php',
    'Teacher' => '../teacher_dashboard.php',
    'Parent' => '../parent_dashboard.php',
    'Student' => '../student_dashboard.php'
];

$redirect = isset($dashboards[$roleName]) ? $dashboards[$roleName] : '../login.php';
header('Location: ' . $redirect);
exit;
?>