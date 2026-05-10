<?php
class Subject
{
    public static function all(PDO $pdo)
    {
        $stmt = $pdo->query('SELECT s.*, c.name AS class_name FROM subjects s LEFT JOIN classes c ON s.class_id = c.id ORDER BY s.id DESC');
        return $stmt->fetchAll();
    }

    public static function find(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('SELECT * FROM subjects WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function create(PDO $pdo, string $code, string $title, ?int $class_id = null, ?string $description = null)
    {
        $stmt = $pdo->prepare('INSERT INTO subjects (code, title, class_id, description) VALUES (:code, :title, :class_id, :description)');
        $stmt->execute(['code' => $code, 'title' => $title, 'class_id' => $class_id, 'description' => $description]);
        return (int)$pdo->lastInsertId();
    }

    public static function update(PDO $pdo, int $id, string $code, string $title, ?int $class_id = null, ?string $description = null)
    {
        $stmt = $pdo->prepare('UPDATE subjects SET code = :code, title = :title, class_id = :class_id, description = :description WHERE id = :id');
        return $stmt->execute(['code' => $code, 'title' => $title, 'class_id' => $class_id, 'description' => $description, 'id' => $id]);
    }

    public static function delete(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('DELETE FROM subjects WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public static function allByClass(PDO $pdo, int $class_id)
    {
        $stmt = $pdo->prepare('SELECT * FROM subjects WHERE class_id = :class_id ORDER BY id DESC');
        $stmt->execute(['class_id' => $class_id]);
        return $stmt->fetchAll();
    }
}
