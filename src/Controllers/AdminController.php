<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Settings;
use App\Models\Prd;

class AdminController
{
    private User $userModel;
    private Settings $settingsModel;
    private Prd $prdModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->settingsModel = new Settings();
        $this->prdModel = new Prd();
    }

    /**
     * Show admin dashboard
     */
    public function dashboard(): void
    {
        AuthController::requireAdmin();

        // Get statistics
        $users = $this->userModel->getAll();
        $totalUsers = count($users);
        $totalPrds = $this->prdModel->getTotalCount();
        
        $activeSubscriptions = 0;
        $totalCredits = 0;
        foreach ($users as $u) {
            // Exclude admins from the statistics to keep them meaningful
            if ($u['role'] === 'admin') {
                continue;
            }
            
            if ($u['subscription_status'] === 'active' || $u['subscription_status'] === 'trial') {
                $activeSubscriptions++;
            }
            $totalCredits += $u['credits'];
        }

        $stats = [
            'total_users' => $totalUsers,
            'total_prds' => $totalPrds,
            'active_subscriptions' => $activeSubscriptions,
            'total_credits' => $totalCredits
        ];

        // Get recent users
        $recentUsers = array_slice($users, 0, 5);

        // Get settings
        $settings = $this->settingsModel->getAll();

        $data = [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'settings' => $settings
        ];

        require_once __DIR__ . '/../Views/admin/dashboard.php';
    }

    /**
     * Show settings page
     */
    public function settings(): void
    {
        AuthController::requireAdmin();

        $settings = $this->settingsModel->getAll();
        
        $feedbackModel = new \App\Models\Feedback();
        $feedbacks = $feedbackModel->getAll(20);

        $data = [
            'settings' => $settings,
            'feedbacks' => $feedbacks
        ];

        require_once __DIR__ . '/../Views/admin/settings.php';
    }

    /**
     * Update settings
     */
    public function updateSettings(): void
    {
        AuthController::requireAdmin();
        header('Content-Type: application/json');

        $aiProvider = $_POST['ai_provider'] ?? '';
        $openaiKey = $_POST['openai_key'] ?? '';
        $geminiKey = $_POST['gemini_key'] ?? '';
        $systemPrompt = $_POST['system_prompt'] ?? '';
        $tutorialVideoUrl = $_POST['tutorial_video_url'] ?? '';

        // Validation
        if (!in_array($aiProvider, ['openai', 'gemini'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid AI provider']);
            return;
        }

        // Prepare settings to update
        $settingsToUpdate = [
            'ai_provider' => $aiProvider,
            'system_prompt' => $systemPrompt,
            'tutorial_video_url' => $tutorialVideoUrl
        ];

        // Only update keys if provided
        if (!empty($openaiKey)) {
            $settingsToUpdate['openai_key'] = $openaiKey;
        }

        if (!empty($geminiKey)) {
            $settingsToUpdate['gemini_key'] = $geminiKey;
        }

        // Update settings
        $success = $this->settingsModel->setMultiple($settingsToUpdate);

        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Settings updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to update settings']);
        }
    }

    /**
     * Show users management page
     */
    public function users(): void
    {
        AuthController::requireAdmin();

        $users = $this->userModel->getAll();

        $data = [
            'users' => $users
        ];

        require_once __DIR__ . '/../Views/admin/users.php';
    }

    /**
     * Add credits to user
     */
    public function addCredits(): void
    {
        AuthController::requireAdmin();
        header('Content-Type: application/json');

        $userId = $_POST['user_id'] ?? '';
        $amount = (int)($_POST['amount'] ?? 0);

        if (empty($userId) || $amount <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid user ID or amount']);
            return;
        }

        $success = $this->userModel->addCredits($userId, $amount);

        if ($success) {
            echo json_encode(['success' => true, 'message' => "Added {$amount} credits successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to add credits']);
        }
    }

    /**
     * Update user subscription status
     */
    public function updateUserStatus(): void
    {
        AuthController::requireAdmin();
        header('Content-Type: application/json');

        $userId = $_POST['user_id'] ?? '';
        $status = $_POST['status'] ?? '';

        if (empty($userId) || !in_array($status, ['active', 'inactive'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
            return;
        }

        $success = $this->userModel->updateSubscriptionStatus($userId, $status);

        if ($success) {
            echo json_encode(['success' => true, 'message' => 'User status updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to update user status']);
        }
    }

    /**
     * Set user credits
     */
    public function setCredits(): void
    {
        AuthController::requireAdmin();
        header('Content-Type: application/json');

        $userId = $_POST['user_id'] ?? '';
        $credits = (int)($_POST['credits'] ?? 0);

        if (empty($userId) || $credits < 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
            return;
        }

        $success = $this->userModel->updateCredits($userId, $credits);

        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Credits updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to update credits']);
        }
    }
}
