<?php
date_default_timezone_set('Africa/Lagos'); // Add this line
require_once __DIR__ . '/../auth/check.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

// Direct auth check
if (!isset($_SESSION['user_id'])) {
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

$userId = (int)$_SESSION['user_id'];
$limit = isset($_GET['limit']) ? min(50, (int)$_GET['limit']) : 10;

try {
    // Get activities for the logged-in teacher
    $stmt = $pdo->prepare('
        SELECT a.*, 
               u.name AS user_name
        FROM activities a
        LEFT JOIN users u ON a.user_id = u.id
        WHERE a.user_id = :user_id
        ORDER BY a.created_at DESC 
        LIMIT :limit
    ');
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format timestamps for display
    foreach ($activities as &$activity) {
        $activity['time_ago'] = timeAgo($activity['created_at']);
    }
    
    // Get today's count
    $countStmt = $pdo->prepare('
        SELECT COUNT(*) FROM activities 
        WHERE user_id = :user_id 
        AND DATE(created_at) = CURDATE()
    ');
    $countStmt->execute(['user_id' => $userId]);
    $todayCount = (int)$countStmt->fetchColumn();
    
    echo json_encode([
        'data' => $activities,
        'today_count' => $todayCount
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'db_error',
        'msg' => $e->getMessage()
    ]);
}

function timeAgo($timestamp) {
    $time = strtotime($timestamp);
    $diff = time() - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('M j', $time);
}
?>