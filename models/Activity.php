<?php
class Activity
{
    public static function log(PDO $pdo, $userId, $userName, $action, $description, $entityType = null, $entityId = null)
    {
        $stmt = $pdo->prepare('
            INSERT INTO activities (user_id, user_name, action, description, entity_type, entity_id) 
            VALUES (:user_id, :user_name, :action, :description, :entity_type, :entity_id)
        ');
        
        return $stmt->execute([
            'user_id' => $userId,
            'user_name' => $userName,
            'action' => $action,
            'description' => $description,
            'entity_type' => $entityType,
            'entity_id' => $entityId
        ]);
    }
    
    public static function getRecent(PDO $pdo, $limit = 10)
    {
        $stmt = $pdo->prepare('
            SELECT * FROM activities 
            ORDER BY created_at DESC 
            LIMIT :limit
        ');
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public static function getTodayCount(PDO $pdo)
    {
        $stmt = $pdo->query('
            SELECT COUNT(*) FROM activities 
            WHERE DATE(created_at) = CURDATE()
        ');
        return (int)$stmt->fetchColumn();
    }
    
    public static function getByEntity(PDO $pdo, $entityType, $entityId)
    {
        $stmt = $pdo->prepare('
            SELECT * FROM activities 
            WHERE entity_type = :entity_type AND entity_id = :entity_id 
            ORDER BY created_at DESC
        ');
        $stmt->execute(['entity_type' => $entityType, 'entity_id' => $entityId]);
        return $stmt->fetchAll();
    }
}
?>