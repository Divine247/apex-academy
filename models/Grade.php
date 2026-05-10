<?php
class Grade
{
    /**
     * Insert or update a grade for a student's assignment
     */
    public static function upsert(PDO $pdo, int $assignment_id, int $student_id, ?string $grade = null, ?string $feedback = null)
    {
        try {
            // Check if grade already exists
            $checkStmt = $pdo->prepare('SELECT id FROM grades WHERE assignment_id = :assignment_id AND student_id = :student_id LIMIT 1');
            $checkStmt->execute([
                'assignment_id' => $assignment_id,
                'student_id' => $student_id
            ]);
            
            $existing = $checkStmt->fetch();
            
            if ($existing) {
                // Update existing grade
                $stmt = $pdo->prepare('
                    UPDATE grades 
                    SET grade = :grade, feedback = :feedback, updated_at = NOW()
                    WHERE id = :id
                ');
                $stmt->execute([
                    'grade' => $grade,
                    'feedback' => $feedback,
                    'id' => $existing['id']
                ]);
                return (int)$existing['id'];
            } else {
                // Insert new grade
                $stmt = $pdo->prepare('
                    INSERT INTO grades (assignment_id, student_id, grade, feedback) 
                    VALUES (:assignment_id, :student_id, :grade, :feedback)
                ');
                $stmt->execute([
                    'assignment_id' => $assignment_id,
                    'student_id' => $student_id,
                    'grade' => $grade,
                    'feedback' => $feedback
                ]);
                return (int)$pdo->lastInsertId();
            }
        } catch (PDOException $e) {
            error_log('Grade::upsert error: ' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Get all grades for an assignment
     */
    public static function getByAssignment(PDO $pdo, int $assignment_id)
    {
        $stmt = $pdo->prepare('
            SELECT g.*, u.name AS student_name, u.email AS student_email
            FROM grades g
            LEFT JOIN users u ON g.student_id = u.id
            WHERE g.assignment_id = :assignment_id
            ORDER BY g.created_at DESC
        ');
        $stmt->execute(['assignment_id' => $assignment_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get grades for a specific student
     */
    public static function getByStudent(PDO $pdo, int $student_id)
    {
        $stmt = $pdo->prepare('
            SELECT g.*, a.title AS assignment_title, s.title AS subject_title
            FROM grades g
            LEFT JOIN assignments a ON g.assignment_id = a.id
            LEFT JOIN subjects s ON a.subject_id = s.id
            WHERE g.student_id = :student_id
            ORDER BY g.created_at DESC
        ');
        $stmt->execute(['student_id' => $student_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get a single grade by ID
     */
    public static function find(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('
            SELECT g.*, u.name AS student_name, a.title AS assignment_title
            FROM grades g
            LEFT JOIN users u ON g.student_id = u.id
            LEFT JOIN assignments a ON g.assignment_id = a.id
            WHERE g.id = :id LIMIT 1
        ');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Delete a grade
     */
    public static function delete(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('DELETE FROM grades WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Get average grade for an assignment
     */
    public static function getAverage(PDO $pdo, int $assignment_id)
    {
        $stmt = $pdo->prepare('
            SELECT AVG(CAST(grade AS DECIMAL(5,2))) as average_grade, 
                   COUNT(*) as total_grades
            FROM grades 
            WHERE assignment_id = :assignment_id 
            AND grade IS NOT NULL 
            AND grade REGEXP "^[0-9]+\.?[0-9]*$"
        ');
        $stmt->execute(['assignment_id' => $assignment_id]);
        return $stmt->fetch();
    }
}
?>