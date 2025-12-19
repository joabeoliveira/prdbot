<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Prd;

class UserController
{
    private User $userModel;
    private Prd $prdModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->prdModel = new Prd();
    }

    /**
     * Show user dashboard
     */
    public function dashboard(): void
    {
        AuthController::requireAuth();

        $userId = AuthController::getCurrentUserId();
        $user = $this->userModel->findById($userId);

        if (!$user) {
            header('Location: /logout');
            exit;
        }

        // Get recent PRDs
        $recentPrds = $this->prdModel->getRecentByUserId($userId, 5);
        $totalPrds = $this->prdModel->countByUserId($userId);

        // Load view
        $data = [
            'user' => $user,
            'credits' => $user['credits'],
            'recentPrds' => $recentPrds,
            'totalPrds' => $totalPrds
        ];

        require_once __DIR__ . '/../Views/user/dashboard.php';
    }

    /**
     * Get user info (API endpoint)
     */
    public function getUserInfo(): void
    {
        AuthController::requireAuth();
        header('Content-Type: application/json');

        $userId = AuthController::getCurrentUserId();
        $user = $this->userModel->findById($userId);

        if (!$user) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'User not found']);
            return;
        }

        echo json_encode([
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'email' => $user['email'],
                'credits' => $user['credits'],
                'subscription_status' => $user['subscription_status']
            ]
        ]);
    }

    /**
     * Get user's PRD history
     */
    public function getPrdHistory(): void
    {
        AuthController::requireAuth();
        header('Content-Type: application/json');

        $userId = AuthController::getCurrentUserId();
        $limit = (int)($_GET['limit'] ?? 10);

        $prds = $this->prdModel->getByUserId($userId, $limit);

        echo json_encode([
            'success' => true,
            'prds' => $prds
        ]);
    }

    /**
     * Get specific PRD
     */
    public function getPrd(): void
    {
        AuthController::requireAuth();
        header('Content-Type: application/json');

        $prdId = $_GET['id'] ?? '';
        $userId = AuthController::getCurrentUserId();

        if (empty($prdId)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'PRD ID is required']);
            return;
        }

        $prd = $this->prdModel->findById($prdId);

        if (!$prd) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'PRD not found']);
            return;
        }

        // Check ownership
        if ($prd['user_id'] !== $userId) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }

        echo json_encode([
            'success' => true,
            'prd' => $prd
        ]);
    }
}
