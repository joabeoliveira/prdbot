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

        if (!$this->validateCsrf()) return;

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
     * Store a new user (Admin)
     */
    public function storeUser(): void
    {
        AuthController::requireAdmin();
        header('Content-Type: application/json');

        if (!$this->validateCsrf()) return;

        $name = \App\Services\SecurityService::sanitize($_POST['name'] ?? '');
        $email = \App\Services\SecurityService::sanitize($_POST['email'] ?? '');
        $phone = \App\Services\SecurityService::sanitize($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'subscriber';
        $credits = (int)($_POST['credits'] ?? 10);

        if (empty($name) || empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Nome, Email e Senha são obrigatórios']);
            return;
        }

        if ($this->userModel->findByEmail($email)) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'Email já cadastrado']);
            return;
        }

        $userId = $this->userModel->create($email, $password, $role, $credits, $name, $phone);

        if ($userId) {
            echo json_encode(['success' => true, 'message' => 'Usuário criado com sucesso']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Falha ao criar usuário']);
        }
    }

    /**
     * Update an existing user (Admin)
     */
    public function updateUser(): void
    {
        AuthController::requireAdmin();
        header('Content-Type: application/json');

        if (!$this->validateCsrf()) return;

        $userId = $_POST['user_id'] ?? '';
        if (empty($userId)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID do usuário é obrigatório']);
            return;
        }

        $data = [];
        if (isset($_POST['name'])) $data['name'] = \App\Services\SecurityService::sanitize($_POST['name']);
        if (isset($_POST['email'])) $data['email'] = \App\Services\SecurityService::sanitize($_POST['email']);
        if (isset($_POST['phone'])) $data['phone'] = \App\Services\SecurityService::sanitize($_POST['phone']);
        if (isset($_POST['role'])) $data['role'] = $_POST['role'];
        if (isset($_POST['credits'])) $data['credits'] = (int)$_POST['credits'];
        if (isset($_POST['subscription_status'])) $data['subscription_status'] = $_POST['subscription_status'];
        if (!empty($_POST['password'])) $data['password'] = $_POST['password'];

        $success = $this->userModel->update($userId, $data);

        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Usuário atualizado com sucesso']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Falha ao atualizar usuário']);
        }
    }

    /**
     * Delete a user (Admin)
     */
    public function deleteUser(): void
    {
        AuthController::requireAdmin();
        header('Content-Type: application/json');

        if (!$this->validateCsrf()) return;

        $userId = $_POST['user_id'] ?? '';
        
        // Don't allow admin to delete themselves
        if ($userId === AuthController::getCurrentUserId()) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Você não pode excluir a si mesmo']);
            return;
        }

        $success = $this->userModel->delete($userId);

        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Usuário excluído com sucesso']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Falha ao excluir usuário']);
        }
    }

    /**
     * Add credits to user
     */
    public function addCredits(): void
    {
        AuthController::requireAdmin();
        header('Content-Type: application/json');

        if (!$this->validateCsrf()) return;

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

        if (!$this->validateCsrf()) return;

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

        if (!$this->validateCsrf()) return;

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

    /**
     * Helper to validate CSRF token for admin actions
     */
    private function validateCsrf(): bool
    {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null;
        if (!\App\Services\SecurityService::validateCsrfToken($token)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return false;
        }
        return true;
    }
}
