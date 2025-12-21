<?php
$pageTitle = 'Pagamento Confirmado - PRDBOT';
require_once __DIR__ . '/../layouts/header.php';

$planName = $_GET['plan'] ?? 'Individual';
$creditsMap = [
    'individual' => 10,
    'professional' => 30,
    'team' => 50
];
$creditsAdded = $creditsMap[strtolower($planName)] ?? 10;
?>

<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 gradient-dark">
    <div class="max-w-md w-full text-center fade-in">
        <!-- Success Icon Animation -->
        <div class="mb-8 relative flex justify-center">
            <div class="absolute inset-0 bg-emerald-500 rounded-full blur-3xl opacity-20 animate-pulse"></div>
            <div class="relative bg-zinc-900 border-2 border-emerald-500/50 w-24 h-24 rounded-full flex items-center justify-center shadow-2xl shadow-emerald-500/20">
                <svg class="w-12 h-12 text-emerald-400 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>

        <div class="glass rounded-3xl p-8 border border-zinc-800 shadow-2xl relative overflow-hidden">
            <!-- Decorative background element -->
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl"></div>
            
            <h1 class="text-3xl font-black text-white mb-2 leading-tight">Pagamento Recebido!</h1>
            <p class="text-emerald-400 font-bold mb-6 tracking-widest uppercase text-xs">Sistema Atualizado com Sucesso</p>
            
            <div class="space-y-4 mb-8">
                <div class="bg-zinc-900/50 border border-zinc-800 rounded-2xl p-4 flex items-center justify-between">
                    <span class="text-zinc-400 text-sm">Plano Adquirido:</span>
                    <span class="text-white font-bold"><?= ucfirst($planName) ?></span>
                </div>
                <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl p-4 flex items-center justify-between">
                    <span class="text-emerald-300/80 text-sm">Créditos Adicionados:</span>
                    <span class="text-emerald-400 font-black text-xl">+ <?= $creditsAdded ?></span>
                </div>
            </div>

            <p class="text-zinc-500 text-sm mb-8 leading-relaxed">
                Seu saldo foi atualizado e seus novos créditos já estão disponíveis para uso imediato.
            </p>

            <?php if (\App\Controllers\AuthController::isAuthenticated()): ?>
                <div class="space-y-3">
                    <a href="/dashboard" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-sm font-black rounded-xl text-white gradient-emerald hover:shadow-xl hover:shadow-primary-500/50 transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98]">
                        <span class="flex items-center">
                            Ir para o Dashboard
                            <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </span>
                    </a>
                </div>
            <?php else: 
                $userBySession = null;
                $sessionId = $_GET['session_id'] ?? null;
                if ($sessionId) {
                    $db = \App\Config\Database::getConnection();
                    $stmt = $db->prepare("SELECT * FROM users WHERE phone = :sid LIMIT 1");
                    $stmt->execute(['sid' => $sessionId]);
                    $userBySession = $stmt->fetch();
                }
            ?>
                <?php if ($userBySession): 
                    // Check if user already has a password (existing user)
                    $isExistingUser = !empty($userBySession['password']) && $userBySession['password'] !== 'Guest Buyer';
                ?>
                    <?php if (!$isExistingUser): ?>
                        <div class="space-y-4">
                            <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl p-4 text-left">
                                <p class="text-emerald-400 text-xs font-bold uppercase mb-2">Finalize seu Cadastro:</p>
                                <p class="text-zinc-300 text-xs leading-relaxed">
                                    Identificamos sua compra para <strong><?= $userBySession['email'] ?></strong>. <br>Defina sua senha abaixo para acessar seus créditos agora mesmo.
                                </p>
                            </div>
                            
                            <form id="setPasswordForm" class="space-y-4">
                                <input type="hidden" name="user_id" value="<?= $userBySession['id'] ?>">
                                <input type="hidden" name="verify_token" value="<?= $sessionId ?>">
                                
                                <div class="text-left">
                                    <label class="block text-xs font-bold text-zinc-500 uppercase mb-2 ml-1">Nome Completo</label>
                                    <input type="text" name="name" required value="<?= htmlspecialchars($userBySession['name'] !== 'Guest Buyer' ? $userBySession['name'] : '') ?>" placeholder="Seu nome" class="w-full px-4 py-3 bg-zinc-900 border border-zinc-800 rounded-xl text-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                                </div>

                                <div class="text-left">
                                    <label class="block text-xs font-bold text-zinc-500 uppercase mb-2 ml-1">WhatsApp / Telefone</label>
                                    <input type="text" name="phone" required placeholder="(00) 00000-0000" class="w-full px-4 py-3 bg-zinc-900 border border-zinc-800 rounded-xl text-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                                </div>

                                <div class="text-left">
                                    <label class="block text-xs font-bold text-zinc-500 uppercase mb-2 ml-1">Crie sua Senha</label>
                                    <input type="password" name="password" required placeholder="Mínimo 6 caracteres" class="w-full px-4 py-3 bg-zinc-900 border border-zinc-800 rounded-xl text-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                                </div>

                                <button type="submit" class="w-full py-4 rounded-xl gradient-emerald text-white font-black shadow-lg hover:shadow-emerald-500/30 transition-all">
                                    Finalizar e Acessar Agora
                                </button>
                            </form>
                        </div>

                        <script>
                            document.getElementById('setPasswordForm').addEventListener('submit', async (e) => {
                                e.preventDefault();
                                const formData = new FormData(e.target);
                                showLoading();
                                
                                try {
                                    const response = await fetch('/auth/set-initial-password', {
                                        method: 'POST',
                                        body: new URLSearchParams(formData)
                                    });
                                    const data = await response.json();
                                    hideLoading();
                                    if (data.success) {
                                        showToast('Senha definida com sucesso!', 'success');
                                        setTimeout(() => window.location.href = '/dashboard', 1000);
                                    } else {
                                        showToast(data.message || 'Erro ao salvar senha', 'error');
                                    }
                                } catch (err) {
                                    hideLoading();
                                    showToast('Erro de conexão', 'error');
                                }
                            });
                        </script>
                    <?php else: ?>
                        <!-- User exists and already has a password -->
                        <div class="space-y-6">
                            <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl p-6 text-center">
                                <div class="w-12 h-12 bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-white font-bold text-lg mb-2">Bem-vindo de volta!</h3>
                                <p class="text-zinc-400 text-sm leading-relaxed">
                                    Identificamos sua conta <strong><?= $userBySession['email'] ?></strong>. Seus novos créditos já foram adicionados e estão prontos para uso.
                                </p>
                            </div>
                            
                            <a href="/login" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-sm font-black rounded-xl text-white gradient-emerald hover:shadow-xl hover:shadow-primary-500/50 transition-all duration-200">
                                <span class="flex items-center">
                                    Fazer Login e Acessar Créditos
                                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    <?php endif; ?>
                <?php elseif ($sessionId): ?>
                    <!-- Waiting for Webhook State -->
                    <div id="preparingAccount" class="space-y-6 py-6">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 border-4 border-emerald-500/30 border-t-emerald-500 rounded-full animate-spin mb-4"></div>
                            <h3 class="text-white font-bold text-lg">Preparando sua conta...</h3>
                            <p class="text-zinc-500 text-sm px-8 mt-2">Estamos confirmando a liberação dos seus créditos junto ao Stripe. Isso leva apenas alguns instantes.</p>
                        </div>
                    </div>

                    <script>
                        // Logic to retry page refresh to give time for Webhook
                        const maxRetries = 6;
                        const retryInterval = 3000; // 3 seconds
                        let currentRetry = parseInt(new URLSearchParams(window.location.search).get('retry') || '0');

                        if (currentRetry < maxRetries) {
                            setTimeout(() => {
                                const url = new URL(window.location.href);
                                url.searchParams.set('retry', currentRetry + 1);
                                window.location.href = url.toString();
                            }, retryInterval);
                        } else {
                            document.getElementById('preparingAccount').innerHTML = `
                                <div class="bg-blue-500/10 border border-blue-500/20 rounded-2xl p-4 text-left">
                                    <p class="text-blue-400 text-xs font-bold uppercase mb-2">Quase lá!</p>
                                    <p class="text-zinc-300 text-xs leading-relaxed">
                                        O Stripe está demorando um pouco mais para confirmar. Use o botão abaixo para ir ao login e use o seu e-mail da compra.
                                    </p>
                                </div>
                                <a href="/login" class="group relative w-full flex justify-center py-4 px-4 border border-zinc-700 text-sm font-black rounded-xl text-white hover:bg-zinc-800 transition-all duration-200 mt-4">
                                    Ir para Login
                                </a>
                            `;
                        }
                    </script>
                <?php else: ?>
                    <div class="space-y-4">
                        <div class="bg-blue-500/10 border border-blue-500/20 rounded-2xl p-4 text-left">
                            <p class="text-blue-400 text-xs font-bold uppercase mb-2">Próximos Passos:</p>
                            <p class="text-zinc-300 text-xs leading-relaxed">
                                Se você acabou de comprar, confira seu e-mail para as instruções de acesso ou use o botão de login para entrar.
                            </p>
                        </div>
                        <a href="/login" class="group relative w-full flex justify-center py-4 px-4 border border-zinc-700 text-sm font-black rounded-xl text-white hover:bg-zinc-800 transition-all duration-200">
                            Ir para Login
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <p class="mt-6 text-xs text-zinc-600">
                Seu recibo e instruções de acesso foram enviados para o seu e-mail.
            </p>
        </div>

        <!-- Support Info -->
        <p class="mt-8 text-zinc-500 text-xs">
            Dúvidas com o pagamento? <a href="#" class="text-zinc-400 hover:text-emerald-400 underline transition-colors">Fale com o suporte</a>
        </p>
    </div>
</div>

<style>
    .gradient-dark {
        background: radial-gradient(circle at top center, #0a0a0a 0%, #000000 100%);
    }
    @keyframes pulse-slow {
        0%, 100% { opacity: 0.2; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(1.1); }
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
