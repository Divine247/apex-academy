<?php
class Material
{
    public static function create(PDO $pdo, int $subject_id, string $title, ?string $description, string $url, ?int $uploaded_by)
    {
        $stmt = $pdo->prepare('INSERT INTO materials (subject_id, title, description, url, uploaded_by) VALUES (:subject_id, :title, :description, :url, :uploaded_by)');
        $stmt->execute(['subject_id' => $subject_id, 'title' => $title, 'description' => $description, 'url' => $url, 'uploaded_by' => $uploaded_by]);
        return (int)$pdo->lastInsertId();
    }

    public static function allByTeacher(PDO $pdo, int $teacher_id)
    {
        $stmt = $pdo->prepare('SELECT m.*, s.title AS subject_title FROM materials m LEFT JOIN subjects s ON m.subject_id = s.id WHERE m.uploaded_by = :tid ORDER BY m.created_at DESC');
        $stmt->execute(['tid' => $teacher_id]);
        return $stmt->fetchAll();
    }

    public static function find(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('SELECT * FROM materials WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function delete(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('DELETE FROM materials WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
