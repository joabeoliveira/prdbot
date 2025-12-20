<?php
$pageTitle = 'Recuperar Senha - PRDBOT';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 gradient-dark">
    <div class="max-w-md w-full space-y-8 fade-in">
        <div class="text-center">
            <h2 class="text-3xl font-black text-white mb-4">Recuperação de Senha</h2>
            <p class="text-zinc-500 font-medium">Digite seu e-mail para receber as instruções de acesso</p>
        </div>

        <div class="glass rounded-3xl shadow-2xl p-8 space-y-6 border border-zinc-800">
            <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl p-6 text-center">
                <p class="text-zinc-300 text-sm leading-relaxed mb-4">
                    Para sua segurança, as solicitações de recuperação de senha estão sendo processadas manualmente pelo nosso suporte durante este período de lançamento.
                </p>
                <div class="space-y-4">
                    <p class="text-white font-bold text-sm">Envie um e-mail para:</p>
                    <p class="text-emerald-400 font-black text-lg select-all">joabeantonio@gmail.com</p>
                </div>
            </div>

            <a href="/login" class="group relative w-full flex justify-center py-3.5 px-4 border border-zinc-700 text-sm font-bold rounded-xl text-white hover:bg-zinc-800 transition-all duration-200">
                Voltar para o Login
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
