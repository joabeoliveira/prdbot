<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Feedback
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Create new feedback
     */
    public function create(string $userId, string $type, string $message): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO feedbacks (user_id, type, message)
            VALUES (:user_id, :type, :message)
        ");
        
        return $stmt->execute([
            'user_id' => $userId,
            'type' => $type,
            'message' => $message
        ]);
    }

    /**
     * Get all feedbacks (admin)
     */
    public function getAll(int $limit = 50): array
    {
        $stmt = $this->db->prepare("
            SELECT f.*, u.email as user_email
            FROM feedbacks f
            LEFT JOIN users u ON f.user_id = u.id
            ORDER BY f.created_at DESC
            LIMIT :limit
        ");
        
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Delete feedback
     */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM feedbacks WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
