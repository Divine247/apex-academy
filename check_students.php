<?php
require_once __DIR__ . '/config/db.php';

echo "<h3>Check Students in Database</h3>";

// Get student role ID
$stmt = $pdo->query("SELECT * FROM roles");
$roles = $stmt->fetchAll();
echo "<h4>Available Roles:</h4>";
echo "<pre>";
print_r($roles);
echo "</pre>";

// Get all users with their roles
$stmt = $pdo->query("
    SELECT u.id, u.name, u.email, r.name as role_name, u.role_id 
    FROM users u 
    LEFT JOIN roles r ON u.role_id = r.id 
    ORDER BY u.role_id, u.name
");
$users = $stmt->fetchAll();

echo "<h4>All Users (Green = Students):</h4>";
echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>";
echo "<tr style='background:#333; color:white;'>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Role ID</th>
      </tr>";

foreach ($users as $user) {
    $isStudent = strtolower($user['role_name']) === 'student';
    $bgColor = $isStudent ? '#d4edda' : '#fff';
    
    echo "<tr style='background:{$bgColor};'>";
    echo "<td><strong>" . $user['id'] . "</strong></td>";
    echo "<td>" . htmlspecialchars($user['name']) . "</td>";
    echo "<td>" . htmlspecialchars($user['email']) . "</td>";
    echo "<td>" . htmlspecialchars($user['role_name']) . "</td>";
    echo "<td>" . $user['role_id'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<br>";
echo "<div style='background:#d4edda; padding:15px; border-radius:5px;'>";
echo "<strong>✅ Students available for grading are highlighted in green above.</strong><br>";
echo "Use the <strong>ID number</strong> when grading a student in the assignments page.";
echo "</div>";

echo "<br><a href='teacher_assignments.php' class='btn btn-primary'>Go to Assignments</a>";
?>