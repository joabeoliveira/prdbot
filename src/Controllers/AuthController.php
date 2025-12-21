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

        // Verify CSRF Token
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null;
        if (!\App\Services\SecurityService::validateCsrfToken($token)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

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
        if (!in_array($user['subscription_status'], ['active', 'trial'])) {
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

        // Verify CSRF Token
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null;
        if (!\App\Services\SecurityService::validateCsrfToken($token)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';

        // Validation
        if (empty($email) || empty($password) || empty($name)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Nome, Email e Senha são obrigatórios']);
            return;
        }

        // Check if user exists
        if ($this->userModel->findByEmail($email)) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'Este email já está cadastrado']);
            return;
        }

        // Create user with 1 free credit for trial
        $userId = $this->userModel->create($email, $password, 'subscriber', 1, $name, $phone);

        if (!$userId) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Falha ao criar usuário']);
            return;
        }

        // Automatically log in the user
        $user = $this->userModel->findById($userId);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        // Trigger n8n webhook for new user
        $this->n8nService->triggerNewUser($email);

        echo json_encode([
            'success' => true,
            'message' => 'Conta criada com sucesso!',
            'redirect' => '/dashboard'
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
     * Alias for isAuthenticated
     */
    public static function isLoggedIn(): bool
    {
        return self::isAuthenticated();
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

    /**
     * Set initial password for guest buyers
     */
    public function setInitialPassword(): void
    {
        header('Content-Type: application/json');
        
        $userId = $_POST['user_id'] ?? '';
        $token = $_POST['verify_token'] ?? '';
        $password = $_POST['password'] ?? '';
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';

        if (empty($userId) || empty($token) || strlen($password) < 6) {
            echo json_encode(['success' => false, 'message' => 'Dados inválidos ou senha muito curta']);
            return;
        }

        $user = $this->userModel->findById($userId);
        
        // Security check: Verify if the token in DB (phone field currently stores session_id) matches
        if (!$user || $user['phone'] !== $token) {
            echo json_encode(['success' => false, 'message' => 'Sessão de verificação inválida ou expirada']);
            return;
        }

        // Update user data: password, name, and replace session_id with REAL phone number
        $this->userModel->update($userId, [
            'password' => $password,
            'name' => $name,
            'phone' => $phone // This overwrites the Stripe Session ID with the actual phone
        ]);

        // Auto login
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        echo json_encode(['success' => true, 'message' => 'Cadastro finalizado com sucesso']);
    }
}
