<?php

namespace App\Controllers;

use App\Models\Feedback;
use App\Models\Settings;

class CustomerCareController
{
    private Feedback $feedbackModel;
    private Settings $settingsModel;

    public function __construct()
    {
        $this->feedbackModel = new Feedback();
        $this->settingsModel = new Settings();
    }

    /**
     * Handle feedback submission via POST
     */
    public function submitFeedback(): void
    {
        AuthController::requireAuth();
        header('Content-Type: application/json');

        $userId = AuthController::getCurrentUserId();
        $type = $_POST['type'] ?? 'suggestion';
        $message = $_POST['message'] ?? '';

        if (empty($message)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Message is required.']);
            return;
        }

        if (!in_array($type, ['suggestion', 'complaint', 'other'])) {
            $type = 'other';
        }

        try {
            $success = $this->feedbackModel->create($userId, $type, $message);
            if ($success) {
                echo json_encode(['success' => true, 'message' => 'Obrigado pelo seu feedback!']);
            } else {
                throw new \Exception('Database error');
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Falha ao enviar feedback.']);
        }
    }

    /**
     * Get tutorial video URL
     */
    public function getTutorialUrl(): void
    {
        AuthController::requireAuth();
        header('Content-Type: application/json');

        $url = $this->settingsModel->get('tutorial_video_url', 'https://www.youtube.com/embed/dQw4w9WgXcQ');
        echo json_encode(['success' => true, 'url' => $url]);
    }
}
