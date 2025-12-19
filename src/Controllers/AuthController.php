<?php

namespace App\Controllers;

use App\Models\User;
use App\Services\N8nService;

class AuthController
{
    private User $userModel;
    private N8nService $n8nService;

    public function __construct()
    {
        $this->userModel = new User();
        $this->n8nService = new N8nService();
    }

    /**
     * Handle login
     */
    public function login(): void
    {
        header('Content-Type: application/json');

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validation
        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Email and password are required']);
            return;
        }

        // Find user
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
            return;
        }

        // Verify password
        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
            return;
        }

        // Check subscription status
        if ($user['subscription_status'] !== 'active') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Account is inactive. Please contact support.']);
            return;
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        // Determine redirect URL based on role
        $redirectUrl = $user['role'] === 'admin' ? '/admin' : '/dashboard';

        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'redirect' => $redirectUrl
        ]);
    }

    /**
     * Handle logout
     */
    public function logout(): void
    {
        session_destroy();
        header('Location: /login');
        exit;
    }

    /**
     * Register new user (if needed in future)
     */
    public function register(): void
    {
        header('Content-Type: application/json');

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validation
        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Email and password are required']);
            return;
        }

        // Check if user exists
        if ($this->userModel->findByEmail($email)) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'Email already registered']);
            return;
        }

        // Create user
        $userId = $this->userModel->create($email, $password);

        if (!$userId) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to create user']);
            return;
        }

        // Trigger n8n webhook for new user
        $this->n8nService->triggerNewUser($email);

        echo json_encode([
            'success' => true,
            'message' => 'Registration successful',
            'user_id' => $userId
        ]);
    }

    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Check if user is admin
     */
    public static function isAdmin(): bool
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    /**
     * Require authentication (middleware)
     */
    public static function requireAuth(): void
    {
        if (!self::isAuthenticated()) {
            header('Location: /login');
            exit;
        }
    }

    /**
     * Require admin role (middleware)
     */
    public static function requireAdmin(): void
    {
        self::requireAuth();
        
        if (!self::isAdmin()) {
            http_response_code(403);
            echo "Access denied. Admin privileges required.";
            exit;
        }
    }

    /**
     * Get current user ID
     */
    public static function getCurrentUserId(): ?string
    {
        return $_SESSION['user_id'] ?? null;
    }
}
