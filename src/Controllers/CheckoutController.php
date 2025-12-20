<?php

namespace App\Controllers;

use App\Controllers\AuthController;
use App\Models\User;

class CheckoutController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index(): void
    {
        AuthController::requireAuth();
        
        $userId = AuthController::getCurrentUserId();
        $user = $this->userModel->findById($userId);
        
        $plans = [
            'individual' => [
                'name' => 'Individual',
                'credits' => 10,
                'price' => 10.00,
                'url' => $_ENV['STRIPE_PLAN_INDIVIDUAL_URL'] ?? 'https://buy.stripe.com/5kQbJ1gJH2sxgpT3m81Fe00'
            ],
            'professional' => [
                'name' => 'Profissional',
                'credits' => 30,
                'price' => 24.90,
                'url' => $_ENV['STRIPE_PLAN_PROFESSIONAL_URL'] ?? 'https://buy.stripe.com/7sY00j2SR9UZb5z9Kw1Fe01'
            ],
            'team' => [
                'name' => 'Equipe',
                'credits' => 50,
                'price' => 39.90,
                'url' => $_ENV['STRIPE_PLAN_TEAM_URL'] ?? 'https://buy.stripe.com/bJedR9dxvc376Pj7Co1Fe02'
            ]
        ];

        require_once __DIR__ . '/../Views/user/checkout.php';
    }

    public function createSession(): void
    {
        AuthController::requireAuth();
        
        $planKey = $_POST['plan'] ?? '';
        $userId = AuthController::getCurrentUserId();
        
        $plans = [
            'individual' => $_ENV['STRIPE_PLAN_INDIVIDUAL_URL'] ?? getenv('STRIPE_PLAN_INDIVIDUAL_URL'),
            'professional' => $_ENV['STRIPE_PLAN_PROFESSIONAL_URL'] ?? getenv('STRIPE_PLAN_PROFESSIONAL_URL'),
            'team' => $_ENV['STRIPE_PLAN_TEAM_URL'] ?? getenv('STRIPE_PLAN_TEAM_URL')
        ];
        
        // Debug URLs if they are missing
        if (empty($plans['individual'])) {
            error_log("CHECKOUT ERROR: Stripe URLs are missing in environment variables!");
        }
        
        if (!isset($plans[$planKey])) {
            header('Location: /checkout');
            exit;
        }

        $stripeUrl = $plans[$planKey];
        // Pass user ID to identify payment in webhook
        $redirectUrl = $stripeUrl . (strpos($stripeUrl, '?') !== false ? '&' : '?') . "client_reference_id=" . $userId;
        
        header('Location: ' . $redirectUrl);
    }
    
    public function success(): void
    {
        AuthController::requireAuth();
        require_once __DIR__ . '/../Views/user/checkout_success.php';
    }
}
