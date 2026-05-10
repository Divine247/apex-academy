<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/models/Activity.php';

session_start();
$userId = $_SESSION['user_id'] ?? 1;
$userName = $_SESSION['user_name'] ?? 'Test Teacher';

// Force log an activity
$result = Activity::log($pdo, $userId, $userName, 'upload', 'Test: Uploaded material via test script', 'material', 999);

if ($result) {
    echo "✅ Activity logged successfully!";
    
    // Check count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM activities WHERE user_id = ? AND DATE(created_at) = CURDATE()");
    $stmt->execute([$userId]);
    echo "<br>Today's count: " . $stmt->fetchColumn();
} else {
    echo "❌ Failed to log activity";
}
?>