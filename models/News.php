<?php
class News
{
    public static function create(PDO $pdo, string $title, string $body, ?int $published_by)
    {
        $stmt = $pdo->prepare('INSERT INTO news (title, body, published_by) VALUES (:title, :body, :published_by)');
        $stmt->execute(['title' => $title, 'body' => $body, 'published_by' => $published_by]);
        return (int)$pdo->lastInsertId();
    }

    public static function all(PDO $pdo)
    {
        $stmt = $pdo->query('SELECT n.*, u.name AS author FROM news n LEFT JOIN users u ON n.published_by = u.id ORDER BY n.published_at DESC');
        return $stmt->fetchAll();
    }

    public static function delete(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('DELETE FROM news WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
