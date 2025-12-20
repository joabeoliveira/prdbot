<?php

namespace App\Controllers;

use App\Models\User;

class StripeWebhookController
{
    private $userModel;
    private $n8nService;

    public function __construct()
    {
        $this->userModel = new User();
        $this->n8nService = new \App\Services\N8nService();
    }

    public function handle(): void
    {
        // Get the payload and signature header
        $payload = @file_get_contents('php://input');
        $sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        $webhookSecret = $_ENV['STRIPE_WEBHOOK_SECRET'] ?? '';

        if (!$payload) {
            http_response_code(400);
            exit;
        }

        // Verify signature if secret is provided
        if (!empty($webhookSecret)) {
            if (empty($sigHeader) || !\App\Services\SecurityService::verifyStripeSignature($payload, $sigHeader, $webhookSecret)) {
                error_log("Stripe Webhook: Signature verification failed.");
                http_response_code(401); // Unauthorized
                exit;
            }
        } else {
            error_log("Stripe Webhook Warning: STRIPE_WEBHOOK_SECRET not set. Skipping signature verification (Security Risk).");
        }

        $event = json_decode($payload, true);

        if (!$event) {
            http_response_code(400);
            exit;
        }

        // Handle the event
        switch ($event['type']) {
            case 'checkout.session.completed':
                $session = $event['data']['object'];
                $this->handleCheckoutSession($session);
                break;
            default:
                // Unhandled event type
                http_response_code(200);
                exit;
        }

        http_response_code(200);
    }

    private function handleCheckoutSession(array $session): void
    {
        $userId = $session['client_reference_id'] ?? null;
        $customerEmail = $session['customer_details']['email'] ?? null;
        
        if (!$userId && !$customerEmail) {
            error_log("Stripe Webhook: Both client_reference_id and email are missing.");
            return;
        }

        // Find or create user by email if ID is missing
        if (!$userId && $customerEmail) {
            $user = $this->userModel->findByEmail($customerEmail);
            if ($user) {
                $userId = $user['id'];
                // Update phone with current session_id for security verification on success page
                $this->userModel->update($userId, ['phone' => $session['id']]);
            } else {
                // Create account for guest buyer
                $tempPassword = bin2hex(random_bytes(8));
                // Use 'phone' field to store session_id for verification
                $userId = $this->userModel->create($customerEmail, $tempPassword, 'subscriber', 0, $session['customer_details']['name'] ?? 'Guest Buyer', $session['id']);
                
                // Trigger n8n webhook for new buyer account
                $this->n8nService->triggerNewUser($customerEmail);
                
                error_log("Stripe Webhook: Created new account for $customerEmail with session verification.");
            }
        }

        if (!$userId) {
            error_log("Stripe Webhook: Could not determine user context.");
            return;
        }

        $amountTotal = $session['amount_total'] ?? 0;
        $creditsToAdd = 0;

        // Map amounts to credits (BRL cents)
        if ($amountTotal >= 1000 && $amountTotal < 2000) {
            $creditsToAdd = 10;
        } elseif ($amountTotal >= 2000 && $amountTotal < 3000) {
            $creditsToAdd = 30;
        } elseif ($amountTotal >= 3000) {
            $creditsToAdd = 50;
        }

        if ($creditsToAdd > 0) {
            $this->userModel->addCredits($userId, $creditsToAdd);
            $this->userModel->updateSubscriptionStatus($userId, 'active');
            error_log("Stripe Webhook: Added $creditsToAdd credits to user $userId");
        }
    }
}
