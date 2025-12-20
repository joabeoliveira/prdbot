<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM users WHERE email = :email LIMIT 1
        ");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        
        return $user ?: null;
    }

    /**
     * Find user by ID
     */
    public function findById(string $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM users WHERE id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        
        return $user ?: null;
    }

    /**
     * Create new user
     */
    public function create(string $email, string $password, string $role = 'subscriber', int $initialCredits = 1, ?string $name = null, ?string $phone = null): ?string
    {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $this->db->prepare("
            INSERT INTO users (email, password, role, credits, subscription_status, name, phone)
            VALUES (:email, :password, :role, :credits, 'trial', :name, :phone)
            RETURNING id
        ");
        
        $stmt->execute([
            'email' => $email,
            'password' => $hashedPassword,
            'role' => $role,
            'credits' => $initialCredits,
            'name' => $name,
            'phone' => $phone
        ]);
        
        $result = $stmt->fetch();
        return $result['id'] ?? null;
    }

    /**
     * Update user details
     */
    public function update(string $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];

        foreach ($data as $key => $value) {
            if ($key === 'password') {
                $fields[] = "password = :password";
                $params['password'] = password_hash($value, PASSWORD_BCRYPT);
            } else {
                $fields[] = "$key = :$key";
                $params[$key] = $value;
            }
        }

        if (empty($fields)) return false;

        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($params);
    }

    /**
     * Delete user
     */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Get all users
     */
    public function getAll(): array
    {
        $stmt = $this->db->query("
            SELECT id, email, name, phone, role, credits, subscription_status, created_at
            FROM users
            ORDER BY created_at DESC
        ");
        
        return $stmt->fetchAll();
    }

    /**
     * Update user credits
     */
    public function updateCredits(string $userId, int $credits): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users SET credits = :credits WHERE id = :user_id
        ");
        
        return $stmt->execute([
            'credits' => $credits,
            'user_id' => $userId
        ]);
    }

    /**
     * Add credits to user
     */
    public function addCredits(string $userId, int $amount): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users SET credits = credits + :amount WHERE id = :user_id
        ");
        
        return $stmt->execute([
            'amount' => $amount,
            'user_id' => $userId
        ]);
    }

    /**
     * Deduct credits from user
     */
    public function deductCredits(string $userId, int $amount = 1): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users 
            SET credits = credits - :amount 
            WHERE id = :user_id AND credits >= :amount
        ");
        
        return $stmt->execute([
            'amount' => $amount,
            'user_id' => $userId
        ]);
    }

    /**
     * Update subscription status
     */
    public function updateSubscriptionStatus(string $userId, string $status): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users SET subscription_status = :status WHERE id = :user_id
        ");
        
        return $stmt->execute([
            'status' => $status,
            'user_id' => $userId
        ]);
    }

    /**
     * Get user credits
     */
    public function getCredits(string $userId): int
    {
        $stmt = $this->db->prepare("
            SELECT credits FROM users WHERE id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch();
        
        return $result['credits'] ?? 0;
    }

    /**
     * Check if user has enough credits
     */
    public function hasCredits(string $userId, int $required = 1): bool
    {
        return $this->getCredits($userId) >= $required;
    }
}
