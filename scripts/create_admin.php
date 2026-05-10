<?php
// CLI helper: create an initial admin user after importing sql/schema.sql
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

$name = $argv[1] ?? 'Admin';
$email = $argv[2] ?? 'admin@school.test';
$password = $argv[3] ?? 'admin123';

$stmt = $pdo->prepare('SELECT id FROM roles WHERE name = :name LIMIT 1');
$stmt->execute(['name' => 'Admin']);
$role = $stmt->fetch();
if (!$role) {
    echo "Admin role not found. Import sql/schema.sql first." . PHP_EOL;
    exit(1);
}
$role_id = (int)$role['id'];

$exists = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$exists->execute(['email' => $email]);
if ($exists->fetch()) {
    echo "User with email {$email} already exists." . PHP_EOL;
    exit(0);
}

$id = User::create($pdo, $name, $email, $password, $role_id);
echo "Created admin user: {$email} (id: {$id}) with password: {$password}" . PHP_EOL;
