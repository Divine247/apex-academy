<?php
// Lightweight User model with simple methods used by the auth handler.
class User
{
    // Find a user by email. Returns associative array or false.
    public static function findByEmail(PDO $pdo, string $email)
    {
        $stmt = $pdo->prepare('SELECT id, name, email, password, role_id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    // Create a user (used by CLI helper).
    public static function create(PDO $pdo, string $name, string $email, string $password, int $role_id)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role_id) VALUES (:name, :email, :password, :role_id)');
        $stmt->execute(['name' => $name, 'email' => $email, 'password' => $hash, 'role_id' => $role_id]);
        return (int)$pdo->lastInsertId();
    }

    // Find user by ID.
    public static function findById(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('SELECT id, name, email, role_id, created_at FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Get role name for a role id
    public static function roleName(PDO $pdo, int $role_id)
    {
        $stmt = $pdo->prepare('SELECT name FROM roles WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $role_id]);
        $r = $stmt->fetch();
        return $r ? $r['name'] : null;
    }
}
