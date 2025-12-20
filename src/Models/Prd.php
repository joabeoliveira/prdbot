<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Prd
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Create new PRD
     */
    public function create(string $userId, string $title, string $inputText, string $outputHtml): ?string
    {
        $stmt = $this->db->prepare("
            INSERT INTO prds (user_id, title, input_text, output_html, created_at)
            VALUES (:user_id, :title, :input_text, :output_html, NOW())
            RETURNING id
        ");
        
        $stmt->execute([
            'user_id' => $userId,
            'title' => $title,
            'input_text' => $inputText,
            'output_html' => $outputHtml
        ]);
        
        $result = $stmt->fetch();

        // Run automatic cleanup of PRDs older than 30 days after a new PRD is created
        $this->cleanOldPrds(30);
        
        return $result['id'] ?? null;
    }

    /**
     * Get PRD by ID
     */
    public function findById(string $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM prds WHERE id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $prd = $stmt->fetch();
        
        return $prd ?: null;
    }

    /**
     * Get all PRDs for a user
     */
    public function getByUserId(string $userId, int $limit = 10): array
    {
        $stmt = $this->db->prepare("
            SELECT id, title, input_text, created_at
            FROM prds 
            WHERE user_id = :user_id
            ORDER BY created_at DESC
            LIMIT :limit
        ");
        
        $stmt->bindValue('user_id', $userId);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Get recent PRDs for a user (for dashboard)
     */
    public function getRecentByUserId(string $userId, int $limit = 5): array
    {
        return $this->getByUserId($userId, $limit);
    }

    /**
     * Get all PRDs (admin)
     */
    public function getAll(int $limit = 50): array
    {
        $stmt = $this->db->prepare("
            SELECT p.id, p.title, p.created_at, u.email as user_email
            FROM prds p
            JOIN users u ON p.user_id = u.id
            ORDER BY p.created_at DESC
            LIMIT :limit
        ");
        
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Count PRDs by user
     */
    public function countByUserId(string $userId): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total FROM prds WHERE user_id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch();
        
        return (int)($result['total'] ?? 0);
    }

    /**
     * Delete PRD
     */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM prds WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Delete all PRDs for a user
     */
    public function deleteByUserId(string $userId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM prds WHERE user_id = :user_id");
        return $stmt->execute(['user_id' => $userId]);
    }

    /**
     * Delete PRDs older than X days to keep database lean
     */
    public function cleanOldPrds(int $days = 30): int
    {
        // Fix for PostgreSQL interval with parameters
        $stmt = $this->db->prepare("DELETE FROM prds WHERE created_at < NOW() - (:days * INTERVAL '1 day')");
        $stmt->bindValue('days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }

    /**
     * Get total PRDs count (admin stats)
     */
    public function getTotalCount(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM prds");
        $result = $stmt->fetch();
        
        return (int)($result['total'] ?? 0);
    }
}
