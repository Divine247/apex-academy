<?php
class SchoolClass
{
    public static function all(PDO $pdo)
    {
        $stmt = $pdo->query('SELECT * FROM classes ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public static function find(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('SELECT * FROM classes WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function create(PDO $pdo, string $name, ?string $description = null)
    {
        try {
            $stmt = $pdo->prepare('INSERT INTO classes (name, description) VALUES (:name, :description)');
            $stmt->execute(['name' => $name, 'description' => $description]);
            return (int)$pdo->lastInsertId();
        } catch (PDOException $e) {
            // Log the actual error
            error_log("Database error in SchoolClass::create: " . $e->getMessage());
            throw $e;
        }
    }

    public static function update(PDO $pdo, int $id, string $name, ?string $description = null)
    {
        $stmt = $pdo->prepare('UPDATE classes SET name = :name, description = :description WHERE id = :id');
        return $stmt->execute(['name' => $name, 'description' => $description, 'id' => $id]);
    }

    public static function delete(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('DELETE FROM classes WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}