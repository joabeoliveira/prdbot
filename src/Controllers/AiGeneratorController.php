<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Settings;
use App\Models\Prd;
use App\Services\OpenAIService;
use App\Services\GeminiService;
use App\Services\N8nService;

class AiGeneratorController
{
    private User $userModel;
    private Settings $settingsModel;
    private Prd $prdModel;
    private N8nService $n8nService;

    public function __construct()
    {
        $this->userModel = new User();
        $this->settingsModel = new Settings();
        $this->prdModel = new Prd();
        $this->n8nService = new N8nService();
    }

    /**
     * Generate PRD using AI
     */
    public function generate(): void
    {
        AuthController::requireAuth();
        set_time_limit(60);
        header('Content-Type: application/json');

        // Verify CSRF Token
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null;
        if (!\App\Services\SecurityService::validateCsrfToken($token)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

        $userId = AuthController::getCurrentUserId();
        $inputText = $_POST['input_text'] ?? '';

        // Validation
        if (empty($inputText)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Input text is required']);
            return;
        }

        // Check if user has credits
        if (!$this->userModel->hasCredits($userId)) {
            http_response_code(403);
            echo json_encode([
                'success' => false, 
                'message' => 'Insufficient credits. Please contact admin to add more credits.'
            ]);
            
            // Trigger low credits webhook
            $user = $this->userModel->findById($userId);
            $this->n8nService->triggerLowCredits($user['email']);
            
            return;
        }

        // Check AI configuration
        if (!$this->settingsModel->isAiConfigured()) {
            http_response_code(500);
            echo json_encode([
                'success' => false, 
                'message' => 'AI is not configured. Please contact administrator.'
            ]);
            return;
        }

        try {
            // Get AI provider and generate PRD
            $provider = $this->settingsModel->getAiProvider();
            $systemPrompt = $this->settingsModel->getSystemPrompt();

            if ($provider === 'openai') {
                $apiKey = $this->settingsModel->getOpenAiKey();
                $aiService = new OpenAIService($apiKey);
            } else {
                $apiKey = $this->settingsModel->getGeminiKey();
                $aiService = new GeminiService($apiKey);
            }

            // Generate PRD
            $generatedPrd = $aiService->generatePrd($inputText, $systemPrompt);

            if (!$generatedPrd) {
                throw new \Exception('Failed to generate PRD from AI service');
            }

            // Deduct credits ONLY after successful generation
            $deducted = $this->userModel->deductCredits($userId, 1);

            if (!$deducted) {
                throw new \Exception('Failed to deduct credits');
            }

            // Extract title from input (first 100 chars or first line)
            $title = $this->extractTitle($inputText);

            // Save PRD to database
            $prdId = $this->prdModel->create($userId, $title, $inputText, $generatedPrd);

            if (!$prdId) {
                // Refund credit if save failed
                $this->userModel->addCredits($userId, 1);
                throw new \Exception('Failed to save PRD');
            }

            // Get remaining credits
            $remainingCredits = $this->userModel->getCredits($userId);

            // Trigger n8n webhook for generation
            $user = $this->userModel->findById($userId);
            $this->n8nService->triggerGeneration($user['email'], $remainingCredits);

            // Return success response
            echo json_encode([
                'success' => true,
                'message' => 'PRD generated successfully',
                'prd_id' => $prdId,
                'output' => $generatedPrd,
                'remaining_credits' => $remainingCredits
            ]);

        } catch (\Exception $e) {
            error_log("PRD Generation Error: " . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to generate PRD: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Extract title from input text
     */
    private function extractTitle(string $text): string
    {
        // Get first line or first 100 characters
        $lines = explode("\n", $text);
        $firstLine = trim($lines[0]);
        
        if (strlen($firstLine) > 100) {
            return substr($firstLine, 0, 97) . '...';
        }
        
        return $firstLine ?: 'Untitled PRD';
    }
}
