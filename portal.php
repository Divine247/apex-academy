<?php
// portal.php - Routes users to their correct dashboard
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/models/User.php';

// If not logged in, go to login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user role
$userId = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id = r.id WHERE u.id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: login.php?error=invalid');
    exit;
}

// Route to correct dashboard
switch ($user['role_name']) {
    case 'Admin':
        $redirect = 'admin_dashboard.php';
        break;
    case 'Teacher':
        $redirect = 'teacher_dashboard.php';
        break;
    case 'Parent':
        $redirect = 'parent_dashboard.php';
        break;
    case 'Student':
        $redirect = 'student_dashboard.php';
        break;
    default:
        // If role not recognized, show error
        echo "<h2>Unknown Role</h2>";
        echo "<p>Your role '{$user['role_name']}' is not recognized.</p>";
        echo "<p><a href='logout.php'>Logout</a></p>";
        exit;
}

// Check if the dashboard file exists
$dashboardPath = __DIR__ . '/' . $redirect;
if (!file_exists($dashboardPath)) {
    echo "<h2>Dashboard Not Found</h2>";
    echo "<p>The {$user['role_name']} dashboard is not available yet.</p>";
    echo "<p>Role: {$user['role_name']}</p>";
    echo "<p>Expected file: {$redirect}</p>";
    echo "<p><a href='logout.php'>Logout</a></p>";
    exit;
}

// Redirect to the appropriate dashboard
header('Location: ' . $redirect);
exit;
?>