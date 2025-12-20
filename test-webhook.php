<?php
/**
 * Script de Simulação de Webhook Stripe
 * Use este script para testar se os créditos estão caindo corretamente
 */

// --- CONFIGURAÇÃO ---
$targetUrl = 'http://localhost:8080/webhook/stripe';
// PEQUE O ID DO USUÁRIO NO BANCO DE DADOS OU NO DASHBOARD
$userId = $argv[1] ?? null; 
$plan = $argv[2] ?? 'individual'; // individual, professional, team

if (!$userId) {
    echo "❌ Erro: Você precisa passar o ID do usuário.\n";
    echo "Exemplo: php test-webhook.php 2dd88afb-f68b-43c1-a018-4af5024a6c57 individual\n";
    exit(1);
}

$amounts = [
    'individual' => 1000,
    'professional' => 2490,
    'team' => 3990
];

$amount = $amounts[$plan] ?? 1000;

// Payload simulando o Stripe Checkout Session Completed
$payload = [
    'type' => 'checkout.session.completed',
    'data' => [
        'object' => [
            'client_reference_id' => $userId,
            'amount_total' => $amount,
            'currency' => 'brl',
            'status' => 'complete',
            'payment_status' => 'paid'
        ]
    ]
];

echo "🚀 Simulando pagamento de " . ($amount/100) . " BRL para o usuário: $userId...\n";

$headers = [
    'Content-Type: application/json'
];

// Add signature if secret is provided in environment or argument
$secret = $argv[3] ?? getenv('STRIPE_WEBHOOK_SECRET');
if ($secret) {
    $timestamp = time();
    $dataToSign = $timestamp . '.' . json_encode($payload);
    $signature = hash_hmac('sha256', $dataToSign, $secret);
    $headers[] = "Stripe-Signature: t=$timestamp,v1=$signature";
    echo "🔐 Assinatura gerada usando o segredo fornecido.\n";
} else {
    echo "⚠️  Aviso: Nenhum STRIPE_WEBHOOK_SECRET fornecido. O teste pode falhar se a verificação estiver ativa no servidor.\n";
}

$ch = curl_init($targetUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    echo "✅ Webhook enviado com sucesso! Verifique o saldo do usuário no dashboard.\n";
} else {
    echo "❌ Erro ao enviar webhook. Código HTTP: $httpCode\n";
    echo "Resposta: $response\n";
}
