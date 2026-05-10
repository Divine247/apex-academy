<?php
class Assignment
{
    public static function create(PDO $pdo, int $subject_id, string $title, ?string $description, ?string $due_date, ?int $created_by)
    {
        $stmt = $pdo->prepare('INSERT INTO assignments (subject_id, title, description, due_date, created_by) VALUES (:subject_id, :title, :description, :due_date, :created_by)');
        $stmt->execute(['subject_id' => $subject_id, 'title' => $title, 'description' => $description, 'due_date' => $due_date, 'created_by' => $created_by]);
        return (int)$pdo->lastInsertId();
    }

    public static function allByTeacher(PDO $pdo, int $teacher_id)
    {
        $stmt = $pdo->prepare('SELECT a.*, s.title AS subject_title FROM assignments a LEFT JOIN subjects s ON a.subject_id = s.id WHERE a.created_by = :tid ORDER BY a.created_at DESC');
        $stmt->execute(['tid' => $teacher_id]);
        return $stmt->fetchAll();
    }

    public static function find(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('SELECT * FROM assignments WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function delete(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('DELETE FROM assignments WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
