<?php
date_default_timezone_set('Africa/Lagos'); // Change to your timezone
require_once __DIR__ . '/../auth/check.php';
require_once __DIR__ . '/../models/Activity.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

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

$pdo = $GLOBALS['pdo'] ?? null;
if (!$pdo) {
    http_response_code(500);
    echo json_encode(['error' => 'DB not configured']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $limit = isset($_GET['limit']) ? min(50, (int)$_GET['limit']) : 10;
    $activities = Activity::getRecent($pdo, $limit);
    
    // Format timestamps for display
    foreach ($activities as &$activity) {
        $activity['time_ago'] = timeAgo($activity['created_at']);
        $activity['icon'] = getActivityIcon($activity['action']);
        $activity['color'] = getActivityColor($activity['action']);
    }
    
    echo json_encode([
        'data' => $activities,
        'today_count' => Activity::getTodayCount($pdo)
    ]);
    exit;
}

// Helper functions
function timeAgo($timestamp) {
    $time = strtotime($timestamp);
    $diff = time() - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('M j', $time);
}

function getActivityIcon($action) {
    $icons = [
        'create' => 'fa-plus-circle',
        'update' => 'fa-edit',
        'delete' => 'fa-trash',
        'register' => 'fa-user-plus',
        'login' => 'fa-sign-in-alt',
        'publish' => 'fa-newspaper'
    ];
    return $icons[$action] ?? 'fa-history';
}

function getActivityColor($action) {
    $colors = [
        'create' => 'success',
        'update' => 'warning',
        'delete' => 'danger',
        'register' => 'primary',
        'login' => 'info',
        'publish' => 'info'
    ];
    return $colors[$action] ?? 'secondary';
}
?>