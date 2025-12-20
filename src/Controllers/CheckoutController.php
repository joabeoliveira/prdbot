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
                'url' => 'https://buy.stripe.com/5kQbJ1gJH2sxgpT3m81Fe00'
            ],
            'professional' => [
                'name' => 'Profissional',
                'credits' => 30,
                'price' => 24.90,
                'url' => 'https://buy.stripe.com/7sY00j2SR9UZb5z9Kw1Fe01'
            ],
            'team' => [
                'name' => 'Equipe',
                'credits' => 50,
                'price' => 39.90,
                'url' => 'https://buy.stripe.com/bJedR9dxvc376Pj7Co1Fe02'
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
            'individual' => 'https://buy.stripe.com/5kQbJ1gJH2sxgpT3m81Fe00',
            'professional' => 'https://buy.stripe.com/7sY00j2SR9UZb5z9Kw1Fe01',
            'team' => 'https://buy.stripe.com/bJedR9dxvc376Pj7Co1Fe02'
        ];
        
        if (!isset($plans[$planKey])) {
            header('Location: /checkout');
            exit;
        }

        $stripeUrl = $plans[$planKey];
        // Pass user ID to identify payment in webhook
        $redirectUrl = $stripeUrl . "?client_reference_id=" . $userId;
        
        header('Location: ' . $redirectUrl);
    }
    
    public function success(): void
    {
        AuthController::requireAuth();
        require_once __DIR__ . '/../Views/user/checkout_success.php';
    }
}
