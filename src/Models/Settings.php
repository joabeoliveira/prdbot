<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Settings
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Get setting value by key
     */
    public function get(string $key): ?string
    {
        $stmt = $this->db->prepare("
            SELECT value FROM settings WHERE key = :key LIMIT 1
        ");
        $stmt->execute(['key' => $key]);
        $result = $stmt->fetch();
        
        return $result['value'] ?? null;
    }

    /**
     * Get all settings as associative array
     */
    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT key, value FROM settings");
        $settings = [];
        
        while ($row = $stmt->fetch()) {
            $settings[$row['key']] = $row['value'];
        }
        
        return $settings;
    }

    /**
     * Set or update a setting
     */
    public function set(string $key, string $value): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO settings (key, value) 
            VALUES (:key, :value)
            ON CONFLICT (key) 
            DO UPDATE SET value = EXCLUDED.value
        ");
        
        return $stmt->execute([
            'key' => $key,
            'value' => $value
        ]);
    }

    /**
     * Set multiple settings at once
     */
    public function setMultiple(array $settings): bool
    {
        $this->db->beginTransaction();
        
        try {
            foreach ($settings as $key => $value) {
                $this->set($key, $value);
            }
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Settings update error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete a setting
     */
    public function delete(string $key): bool
    {
        $stmt = $this->db->prepare("DELETE FROM settings WHERE key = :key");
        return $stmt->execute(['key' => $key]);
    }

    /**
     * Get AI provider (openai or gemini)
     */
    public function getAiProvider(): string
    {
        return $this->get('ai_provider') ?? 'openai';
    }

    /**
     * Get OpenAI API key
     */
    public function getOpenAiKey(): ?string
    {
        return $this->get('openai_key');
    }

    /**
     * Get Gemini API key
     */
    public function getGeminiKey(): ?string
    {
        return $this->get('gemini_key');
    }

    /**
     * Get system prompt for AI
     */
    public function getSystemPrompt(): string
    {
        $default = 'You are an expert Product Manager. Generate a comprehensive, professional PRD (Product Requirements Document) based on the user\'s input. The PRD should include: Executive Summary, Product Vision, Target Audience, Key Features, User Stories, Technical Requirements, Success Metrics, and Timeline. Format the output in clean, structured Markdown.';
        
        return $this->get('system_prompt') ?? $default;
    }

    /**
     * Check if AI is properly configured
     */
    public function isAiConfigured(): bool
    {
        $provider = $this->getAiProvider();
        
        if ($provider === 'openai') {
            $key = $this->getOpenAiKey();
        } else {
            $key = $this->getGeminiKey();
        }
        
        return !empty($key);
    }
}
