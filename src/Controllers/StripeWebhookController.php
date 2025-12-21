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
        try {
            // Get the payload and signature header
            $payload = @file_get_contents('php://input');
            $sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
            $webhookSecret = $_ENV['STRIPE_WEBHOOK_SECRET'] ?? '';

            if (!$payload) {
                error_log("Stripe Webhook Error: Empty payload received.");
                http_response_code(400);
                exit;
            }

            // Verify signature if secret is provided
            if (!empty($webhookSecret)) {
                if (empty($sigHeader) || !\App\Services\SecurityService::verifyStripeSignature($payload, $sigHeader, $webhookSecret)) {
                    error_log("Stripe Webhook: Signature verification failed.");
                    http_response_code(401);
                    exit;
                }
            }

            $event = json_decode($payload, true);
            if (!$event) {
                error_log("Stripe Webhook Error: Invalid JSON payload.");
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
                    error_log("Stripe Webhook: Received unhandled event type: " . $event['type']);
                    http_response_code(200);
                    exit;
            }

            http_response_code(200);
        } catch (\Exception $e) {
            error_log("STRIPE WEBHOOK CRITICAL ERROR: " . $e->getMessage());
            error_log("Trace: " . $e->getTraceAsString());
            http_response_code(500); // Fail so Stripe retries
            echo "Internal Server Error";
        }
    }

    private function handleCheckoutSession(array $session): void
    {
        $userId = $session['client_reference_id'] ?? null;
        $customerEmail = $session['customer_details']['email'] ?? null;
        $sessionId = $session['id'] ?? 'unknown';
        
        error_log("Stripe Webhook: Processing session $sessionId for email: $customerEmail");

        if (!$userId && !$customerEmail) {
            error_log("Stripe Webhook Error: Both client_reference_id and email are missing.");
            return;
        }

        // Find or create user by email if ID is missing
        if (!$userId && $customerEmail) {
            $user = $this->userModel->findByEmail($customerEmail);
            if ($user) {
                $userId = $user['id'];
                error_log("Stripe Webhook: Found existing user $userId for email $customerEmail");
                $this->userModel->update($userId, ['phone' => $sessionId]);
            } else {
                error_log("Stripe Webhook: Creating new guest account for $customerEmail");
                $tempPassword = bin2hex(random_bytes(8));
                $userId = $this->userModel->create($customerEmail, $tempPassword, 'subscriber', 0, $session['customer_details']['name'] ?? 'Guest Buyer', $sessionId);
                
                if ($userId) {
                    $this->n8nService->triggerNewUser($customerEmail);
                    error_log("Stripe Webhook: Success! Created user $userId");
                } else {
                    error_log("Stripe Webhook Error: Failed to create user in database.");
                }
            }
        }

        if (!$userId) {
            error_log("Stripe Webhook Error: Could not determined user ID.");
            return;
        }

        $amountTotal = $session['amount_total'] ?? 0;
        $creditsToAdd = 0;

        error_log("Stripe Webhook: Payment amount total: $amountTotal");

        // Map amounts to credits (BRL cents)
        if ($amountTotal >= 1000 && $amountTotal < 2000) {
            $creditsToAdd = 10;
        } elseif ($amountTotal >= 2000 && $amountTotal < 3000) {
            $creditsToAdd = 30;
        } elseif ($amountTotal >= 3000) {
            $creditsToAdd = 50;
        } elseif ($amountTotal === 0) {
            // Support for 100% OFF coupons for testing
            error_log("Stripe Webhook: 100% Discount detected. Adding default 10 credits for test.");
            $creditsToAdd = 10; 
        }

        if ($creditsToAdd > 0) {
            $this->userModel->addCredits($userId, $creditsToAdd);
            $this->userModel->updateSubscriptionStatus($userId, 'active');
            error_log("Stripe Webhook: Added $creditsToAdd credits to user $userId");
        }
    }
}
