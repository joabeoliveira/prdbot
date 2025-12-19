<?php

namespace App\Services;

class N8nService
{
    private ?string $newUserWebhook;
    private ?string $generationWebhook;
    private ?string $lowCreditsWebhook;

    public function __construct()
    {
        $this->newUserWebhook = $_ENV['N8N_WEBHOOK_NEW_USER'] ?? getenv('N8N_WEBHOOK_NEW_USER') ?: null;
        $this->generationWebhook = $_ENV['N8N_WEBHOOK_GENERATION'] ?? getenv('N8N_WEBHOOK_GENERATION') ?: null;
        $this->lowCreditsWebhook = $_ENV['N8N_WEBHOOK_LOW_CREDITS'] ?? getenv('N8N_WEBHOOK_LOW_CREDITS') ?: null;
    }

    /**
     * Trigger new user webhook
     */
    public function triggerNewUser(string $email): void
    {
        if (!$this->newUserWebhook) {
            return;
        }

        $data = [
            'event' => 'new_user',
            'email' => $email,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        $this->sendWebhook($this->newUserWebhook, $data);
    }

    /**
     * Trigger PRD generation webhook
     */
    public function triggerGeneration(string $email, int $remainingCredits): void
    {
        if (!$this->generationWebhook) {
            return;
        }

        $data = [
            'event' => 'prd_generated',
            'email' => $email,
            'remaining_credits' => $remainingCredits,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        $this->sendWebhook($this->generationWebhook, $data);
    }

    /**
     * Trigger low credits webhook
     */
    public function triggerLowCredits(string $email): void
    {
        if (!$this->lowCreditsWebhook) {
            return;
        }

        $data = [
            'event' => 'low_credits',
            'email' => $email,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        $this->sendWebhook($this->lowCreditsWebhook, $data);
    }

    /**
     * Send webhook via cURL (non-blocking)
     */
    private function sendWebhook(string $url, array $data): void
    {
        // Use async curl for non-blocking requests
        $ch = curl_init($url);
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_TIMEOUT_MS => 500, // Short timeout to avoid blocking
            CURLOPT_NOSIGNAL => 1
        ]);

        // Execute in background (fire and forget)
        curl_exec($ch);
        
        // Log errors but don't fail the main request
        if (curl_errno($ch)) {
            error_log("n8n Webhook Error: " . curl_error($ch));
        }
        
        curl_close($ch);
    }

    /**
     * Test webhook connection
     */
    public function testWebhook(string $url): bool
    {
        $data = [
            'event' => 'test',
            'timestamp' => date('Y-m-d H:i:s')
        ];

        $ch = curl_init($url);
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_TIMEOUT => 5
        ]);

        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $httpCode >= 200 && $httpCode < 300;
    }
}
