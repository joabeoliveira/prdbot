<?php

namespace App\Controllers;

use App\Models\User;

class StripeWebhookController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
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
        if (!$userId) {
            error_log("Stripe Webhook: client_reference_id missing.");
            return;
        }

        // We need to fetch the line items to know what was bought
        // Since we are using Payment Links, we can also map by price_id if it's available in the payload
        // Note: For full robustness, one would call Stripe API to get line items.
        // For MVP, we can look at dynamic descriptors or just log and manual verify if needed, 
        // but let's try to be smart.
        
        // Actually, in a session completed event, we often need to call the API to get line items.
        // But let's assume for now we use the amount total as a fallback or if we have price IDs.
        
        $amountTotal = $session['amount_total'] ?? 0;
        $creditsToAdd = 0;

        // Map amounts to credits (BRL cents)
        if ($amountTotal === 1000) {
            $creditsToAdd = 10;
        } elseif ($amountTotal === 2490) {
            $creditsToAdd = 30;
        } elseif ($amountTotal === 3990) {
            $creditsToAdd = 50;
        }

        if ($creditsToAdd > 0) {
            $this->userModel->addCredits($userId, $creditsToAdd);
            $this->userModel->updateSubscriptionStatus($userId, 'active');
            error_log("Stripe Webhook: Added $creditsToAdd credits to user $userId");
        }
    }
}
