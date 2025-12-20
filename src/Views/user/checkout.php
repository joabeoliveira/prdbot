<?php
$pageTitle = 'Comprar Créditos - PRDBOT';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-screen gradient-dark py-20 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-16 animate-slide-in">
            <h1 class="text-4xl font-black text-white mb-4">Escolha o seu plano</h1>
            <p class="text-zinc-500 font-medium">Adicione créditos para continuar gerando PRDs profissionais</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <?php foreach ($plans as $key => $plan): ?>
            <div class="glass p-8 rounded-[40px] border border-zinc-800 flex flex-col hover:border-emerald-500/30 transition-all group scale-in hover:-translate-y-2">
                <h3 class="text-xl font-black text-gray-400 mb-2"><?= $plan['name'] ?></h3>
                <div class="flex items-baseline mb-6">
                    <span class="text-4xl font-black text-white">R$ <?= number_format($plan['price'], 2, ',', '.') ?></span>
                </div>
                
                <div class="bg-emerald-500/10 rounded-2xl p-4 mb-8 text-center text-emerald-400 border border-emerald-500/20">
                    <span class="text-2xl font-black"><?= $plan['credits'] ?></span>
                    <span class="text-xs font-bold uppercase tracking-widest ml-1">Créditos</span>
                </div>

                <ul class="space-y-4 mb-10 flex-1 text-zinc-400 text-sm font-medium">
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                        <span>Sem mensalidades</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                        <span>Créditos vitalícios</span>
                    </li>
                </ul>

                <form action="/checkout/create-session" method="POST">
                    <input type="hidden" name="plan" value="<?= $key ?>">
                    <button type="submit" class="w-full py-4 rounded-2xl gradient-emerald text-white font-black hover:shadow-lg hover:shadow-emerald-500/30 transition-all active:scale-95">
                        Selecionar
                    </button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-16 text-center">
            <a href="/dashboard" class="text-zinc-500 hover:text-white transition-colors flex items-center justify-center space-x-2 font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Voltar ao Dashboard</span>
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
