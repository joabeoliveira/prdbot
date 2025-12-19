<?php
$pageTitle = 'Painel Administrativo - AI PRD Generator';
require_once __DIR__ . '/../layouts/header.php';

// Data from controller
$stats = $data['stats'] ?? [];
$recentUsers = $data['recentUsers'] ?? [];
$settings = $data['settings'] ?? [];
?>

<div class="min-h-screen gradient-dark flex flex-col md:flex-row">
    <!-- Sidebar Admin -->
    <aside class="w-full md:w-64 glass border-r border-zinc-800 p-6 md:h-screen sticky top-0 flex flex-col">
        <div class="flex items-center mb-10">
            <div class="h-10 w-10 gradient-emerald rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <span class="ml-3 text-lg font-black text-white">Admin Panel</span>
        </div>

        <nav class="space-y-4 flex-1">
            <a href="/admin/dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-emerald-900/30 text-emerald-400 font-bold border border-emerald-700/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="/admin/users" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-zinc-900 hover:text-white transition-all border border-transparent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Usuários</span>
            </a>
            <a href="/admin/settings" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-zinc-900 hover:text-white transition-all border border-transparent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Configurações</span>
            </a>
            
            <div class="pt-4 mt-4 border-t border-zinc-800">
                <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest px-4 mb-2">Visão do Usuário</p>
                <a href="/dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-emerald-400 hover:bg-emerald-900/20 transition-all border border-transparent">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span class="font-bold">Gerador de PRD</span>
                </a>
            </div>
        </nav>

        <div class="pt-10 mb-4 border-t border-zinc-800">
            <a href="/logout" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-900/20 transition-all border border-transparent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span class="font-bold">Sair</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <header class="flex justify-between items-center mb-12 fade-in">
            <div>
                <h1 class="text-4xl font-black text-white tracking-tight">Dashboard Administrativo</h1>
                <p class="text-gray-500 font-medium mt-1">Visão geral do ecossistema AI PRD Bot</p>
            </div>
            <div class="flex items-center space-x-4 glass p-2 rounded-2xl border border-zinc-800">
                <div class="bg-zinc-800 p-2 rounded-xl text-primary-400 font-bold text-xs">ADMIN</div>
                <span class="text-gray-300 font-semibold pr-2">Sistema</span>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            <div class="glass rounded-3xl p-8 border border-zinc-800 hover:border-emerald-700/30 transition-all shadow-2xl fade-in" style="animation-delay: 0.1s">
                <p class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-2">Total Usuários</p>
                <p class="text-5xl font-black text-white"><?= $stats['total_users'] ?? 0 ?></p>
            </div>
            <div class="glass rounded-3xl p-8 border border-zinc-800 hover:border-emerald-700/30 transition-all shadow-2xl fade-in" style="animation-delay: 0.2s">
                <p class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-2">Total PRDs</p>
                <p class="text-5xl font-black text-white"><?= $stats['total_prds'] ?? 0 ?></p>
            </div>
            <div class="glass rounded-3xl p-8 border border-zinc-800 hover:border-emerald-700/30 transition-all shadow-2xl fade-in" style="animation-delay: 0.3s">
                <p class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-2">Assinaturas</p>
                <p class="text-5xl font-black text-white"><?= $stats['active_subscriptions'] ?? 0 ?></p>
            </div>
            <div class="glass rounded-3xl p-8 border border-zinc-800 hover:border-emerald-700/30 transition-all shadow-2xl fade-in" style="animation-delay: 0.4s">
                <p class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-2">Créditos</p>
                <p class="text-5xl font-black text-white"><?= number_format($stats['total_credits'] ?? 0) ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Users -->
            <div class="lg:col-span-2 glass rounded-[2.5rem] p-10 border border-zinc-800 slide-in shadow-2xl">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-black text-white">Usuários Recentes</h2>
                    <a href="/admin/users" class="bg-zinc-800 px-4 py-2 rounded-xl text-primary-400 text-sm font-bold border border-zinc-700 hover:bg-zinc-700 transition-all">Ver todos</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-gray-500 text-sm border-b border-zinc-800">
                                <th class="pb-6 font-bold uppercase tracking-widest">Email</th>
                                <th class="pb-6 font-bold uppercase tracking-widest">Status</th>
                                <th class="pb-6 font-bold uppercase tracking-widest">Data</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-300">
                            <?php foreach ($recentUsers as $user): ?>
                                <tr class="border-b border-zinc-800/30 hover:bg-zinc-900/40 transition-colors group">
                                    <td class="py-6 font-bold group-hover:text-primary-400 transition-colors"><?= htmlspecialchars($user['email']) ?></td>
                                    <td class="py-6">
                                        <span class="px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest <?= $user['subscription_status'] === 'active' ? 'bg-emerald-900/30 text-emerald-400 border border-emerald-700/30' : 'bg-red-900/30 text-red-400 border border-red-700/30' ?>">
                                            <?= htmlspecialchars($user['subscription_status']) ?>
                                        </span>
                                    </td>
                                    <td class="py-6 text-sm font-medium text-gray-500"><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- AI Settings Quick View -->
            <div class="glass rounded-[2.5rem] p-10 border border-zinc-800 slide-in shadow-2xl" style="animation-delay: 0.1s">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-black text-white">Status da IA</h2>
                    <div class="h-10 w-10 bg-emerald-900/30 border border-emerald-700/50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <div class="bg-zinc-950 p-6 rounded-2xl border border-zinc-900">
                        <p class="text-xs font-black text-gray-500 uppercase tracking-widest mb-4">Provedor Ativo</p>
                        <div class="flex items-center space-x-3">
                            <div class="h-12 w-12 bg-zinc-900 rounded-xl flex items-center justify-center border border-zinc-800">
                                <span class="font-black text-emerald-400">AI</span>
                            </div>
                            <span class="text-xl font-black text-white uppercase"><?= htmlspecialchars($settings['ai_provider'] ?? 'OpenAI') ?></span>
                        </div>
                    </div>

                    <div class="bg-zinc-950 p-6 rounded-2xl border border-zinc-900 space-y-4">
                        <p class="text-xs font-black text-gray-500 uppercase tracking-widest">API Keys Status</p>
                        <div class="flex justify-between items-center bg-zinc-900/50 p-3 rounded-xl">
                            <span class="text-sm font-bold text-gray-400">OpenAI</span>
                            <span class="text-xs font-black <?= !empty($settings['openai_key']) ? 'text-emerald-400' : 'text-zinc-600' ?> uppercase">
                                <?= !empty($settings['openai_key']) ? 'ATIVO' : 'OFF' ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center bg-zinc-900/50 p-3 rounded-xl">
                            <span class="text-sm font-bold text-gray-400">Gemini</span>
                            <span class="text-xs font-black <?= !empty($settings['gemini_key']) ? 'text-emerald-400' : 'text-zinc-600' ?> uppercase">
                                <?= !empty($settings['gemini_key']) ? 'ATIVO' : 'OFF' ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <a href="/admin/settings" class="mt-8 block w-full py-4 text-center gradient-emerald text-white rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-emerald-900/20 hover:scale-[1.02] transition-all">Configurações</a>
            </div>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
