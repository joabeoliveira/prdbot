<?php
$pageTitle = 'Dashboard - AI PRD Generator';
require_once __DIR__ . '/../layouts/header.php';

// User data from controller
$user = $data['user'] ?? [];
$credits = $data['credits'] ?? 0;
$recentPrds = $data['recentPrds'] ?? [];
$totalPrds = $data['totalPrds'] ?? 0;
?>

<div class="min-h-screen gradient-dark">
    <!-- Navigation -->
    <nav class="glass border-b border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <img src="/assets/img/logo.svg" alt="PRDBOT" class="h-10 w-auto">
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2 bg-primary-900/30 border border-primary-700/30 px-3 py-1.5 rounded-xl backdrop-blur-sm">
                        <svg class="w-4 h-4 text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-bold text-primary-300 text-sm"><?= $credits ?></span>
                        <a href="/checkout" class="ml-1 text-[10px] gradient-emerald px-1.5 py-0.5 rounded-md text-white font-black hover:scale-110 transition-transform shadow-lg shadow-emerald-500/20" title="Comprar Créditos">
                            +
                        </a>
                    </div>
                    <span class="text-gray-300 text-sm"><?= htmlspecialchars($user['email']) ?></span>
                    
                    <?php if ($user['role'] === 'admin'): ?>
                    <a href="/admin/dashboard" class="flex items-center space-x-2 bg-zinc-800 border border-zinc-700 px-4 py-2 rounded-xl text-primary-400 hover:bg-zinc-700 transition-all font-bold text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Voltar ao Admin</span>
                    </a>
                    <?php endif; ?>

                    <a href="/logout" class="text-gray-400 hover:text-primary-400 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Credits Card -->
            <div class="glass rounded-2xl shadow-2xl p-6 border border-zinc-800 hover:border-primary-700/50 transition-all fade-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-400">Créditos Disponíveis</p>
                        <p class="text-4xl font-black text-primary-400 mt-2"><?= $credits ?></p>
                    </div>
                    <div class="h-14 w-14 bg-primary-900/30 border border-primary-700/30 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total PRDs Card -->
            <div class="glass rounded-2xl shadow-2xl p-6 border border-zinc-800 hover:border-primary-700/50 transition-all fade-in" style="animation-delay: 0.1s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-400">PRDs Gerados</p>
                        <p class="text-4xl font-black text-primary-400 mt-2"><?= $totalPrds ?></p>
                    </div>
                    <div class="h-14 w-14 bg-primary-900/30 border border-primary-700/30 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Status Card -->
            <div class="glass rounded-2xl shadow-2xl p-6 border border-zinc-800 hover:border-primary-700/50 transition-all fade-in" style="animation-delay: 0.2s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-400">Status da Conta</p>
                        <?php if ($user['subscription_status'] === 'trial'): ?>
                            <p class="text-lg font-black text-amber-500 mt-2 flex items-center">
                                <span class="relative flex h-3 w-3 mr-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                                </span>
                                Modo Trial
                            </p>
                        <?php else: ?>
                            <p class="text-lg font-black text-emerald-400 mt-2 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Assinante Premium
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="h-14 w-14 bg-primary-900/30 border border-primary-700/30 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRD Generator Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Generator Form -->
            <div class="lg:col-span-2">
                <div class="glass rounded-3xl shadow-2xl p-8 border border-zinc-800 slide-in">
                    <h2 class="text-3xl font-black text-white mb-6 flex items-center">
                        <svg class="w-8 h-8 text-primary-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Gerar Novo PRD
                    </h2>
                    
                    <form id="generateForm" class="space-y-6">
                        <div>
                            <label for="input_text" class="block text-sm font-bold text-gray-300 mb-3">
                                Descreva sua ideia de produto
                            </label>
                            <textarea 
                                id="input_text" 
                                name="input_text" 
                                rows="10" 
                                required
                                class="w-full px-4 py-4 bg-zinc-900 border border-zinc-700 text-white rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none hover:border-zinc-600 transition-colors placeholder-gray-500"
                                placeholder="Ex: Um aplicativo mobile para gerenciamento de tarefas com IA que sugere prioridades baseadas no histórico do usuário..."
                            ></textarea>
                        </div>

                        <button 
                            type="submit" 
                            id="generateBtn"
                            class="w-full gradient-emerald text-white font-bold py-4 px-6 rounded-xl hover:shadow-xl hover:shadow-primary-500/50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                            <?= $credits <= 0 ? 'disabled' : '' ?>
                        >
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Gerar PRD com IA
                            </span>
                        </button>

                        <?php if ($credits <= 0): ?>
                        <div class="bg-red-900/30 border border-red-700 rounded-2xl p-6 backdrop-blur-sm text-center">
                            <p class="text-red-300 text-sm font-bold mb-4">
                                ⚠️ Você atingiu o limite de créditos do seu plano.
                            </p>
                            <a href="/checkout" class="inline-flex items-center px-6 py-3 rounded-xl gradient-emerald text-white font-black shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 transition-all transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                                    <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd" />
                                </svg>
                                Adquirir mais créditos
                            </a>
                        </div>
                        <?php endif; ?>
                    </form>

                    <!-- PRD Output -->
                    <div id="prdOutput" class="hidden mt-8 space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-2xl font-black text-white">PRD Gerado</h3>
                            <div class="flex space-x-2">
                                <button onclick="copyPrd()" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-gray-200 rounded-xl transition-colors flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Copiar</span>
                                </button>
                                <button onclick="downloadDocx()" class="px-4 py-2 gradient-emerald text-white rounded-xl transition-all hover:shadow-lg hover:shadow-primary-500/50 flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span>Baixar Word (.docx)</span>
                                </button>
                            </div>
                        </div>
                        <div id="prdContent" class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 prose prose-invert max-w-none">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent PRDs Sidebar -->
            <div class="lg:col-span-1">
                <div class="glass rounded-3xl shadow-2xl p-6 border border-zinc-800 sticky top-8 slide-in" style="animation-delay: 0.1s">
                    <h3 class="text-xl font-black text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 text-primary-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                        </svg>
                        PRDs Recentes
                    </h3>
                    
                    <?php if (empty($recentPrds)): ?>
                        <p class="text-gray-500 text-sm">Nenhum PRD gerado ainda.</p>
                    <?php else: ?>
                            <?php foreach ($recentPrds as $prd): ?>
                                <div onclick="loadPrd('<?= $prd['id'] ?>')" class="bg-zinc-900 border border-zinc-800 rounded-xl p-4 hover:border-primary-700/50 transition-all cursor-pointer group">
                                    <p class="font-semibold text-gray-200 text-sm truncate group-hover:text-primary-400 transition-colors"><?= htmlspecialchars($prd['title']) ?></p>
                                    <p class="text-xs text-gray-500 mt-2 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                        <?= date('d/m/Y H:i', strtotime($prd['created_at'])) ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="mt-10 pt-6 border-t border-zinc-800 space-y-3">
                        <button onclick="openTutorial()" class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl text-emerald-400 hover:bg-emerald-900/10 transition-all border border-emerald-900/30">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="font-bold text-sm">Ver Tutorial</span>
                        </button>
                        
                        <button onclick="openFeedback()" class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl text-zinc-400 hover:bg-zinc-800 transition-all border border-transparent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            <span class="font-bold text-sm">Sugestões / Críticas</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Tutorial Modal -->
<div id="tutorialModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeTutorial()"></div>
    <div class="relative w-full max-w-4xl glass rounded-3xl border border-zinc-800 overflow-hidden shadow-2xl">
        <div class="flex items-center justify-between p-6 border-b border-zinc-800">
            <h3 class="text-xl font-black text-white">Tutorial PRDBOT</h3>
            <button onclick="closeTutorial()" class="text-zinc-500 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="aspect-video">
            <iframe id="tutorialIframe" class="w-full h-full" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>
</div>

<!-- Feedback Modal -->
<div id="feedbackModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeFeedback()"></div>
    <div class="relative w-full max-w-lg glass rounded-3xl border border-zinc-800 shadow-2xl fade-in">
        <div class="p-8">
            <h3 class="text-2xl font-black text-white mb-6">Ajude a melhorar o PRDBOT</h3>
            
            <form id="feedbackForm" class="space-y-6">
                <div>
                    <label class="block text-xs font-black text-zinc-500 uppercase tracking-widest mb-3">Tipo de Contato</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer group">
                            <input type="radio" name="type" value="suggestion" checked class="sr-only peer">
                            <div class="px-4 py-2 text-center rounded-xl bg-zinc-900 border border-zinc-800 text-zinc-500 peer-checked:bg-emerald-900/30 peer-checked:text-emerald-400 peer-checked:border-emerald-700/50 group-hover:border-zinc-700 transition-all font-bold text-sm">Sugestão</div>
                        </label>
                        <label class="cursor-pointer group">
                            <input type="radio" name="type" value="complaint" class="sr-only peer">
                            <div class="px-4 py-2 text-center rounded-xl bg-zinc-900 border border-zinc-800 text-zinc-500 peer-checked:bg-red-900/30 peer-checked:text-red-400 peer-checked:border-red-700/50 group-hover:border-zinc-700 transition-all font-bold text-sm">Crítica</div>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="fb_message" class="block text-xs font-black text-zinc-500 uppercase tracking-widest mb-3">Sua Mensagem</label>
                    <textarea id="fb_message" name="message" rows="5" required class="w-full px-4 py-4 bg-zinc-900 border border-zinc-800 text-white rounded-xl focus:ring-2 focus:ring-primary-500 resize-none" placeholder="Conte-nos o que você está achando ou o que podemos melhorar..."></textarea>
                </div>

                <div class="flex space-x-4 pt-2">
                    <button type="button" onclick="closeFeedback()" class="flex-1 px-6 py-3 bg-zinc-800 text-zinc-500 rounded-xl font-bold hover:bg-zinc-700 hover:text-white transition-all">Cancelar</button>
                    <button type="submit" class="flex-2 px-8 py-3 gradient-emerald text-white rounded-xl font-black hover:shadow-xl hover:shadow-primary-500/30 transition-all transform hover:scale-[1.02]">Enviar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Docx download will be handled by native browser Blob -->

<script>
    let currentPrdContent = '';

    async function loadPrd(id) {
        showLoading();
        try {
            const response = await fetch(`/get-prd?id=${id}`);
            const data = await response.json();
            
            if (data.success) {
                currentPrdContent = data.prd.output_html;
                document.getElementById('prdContent').innerHTML = marked.parse(currentPrdContent);
                document.getElementById('prdOutput').classList.remove('hidden');
                document.getElementById('prdOutput').scrollIntoView({ behavior: 'smooth' });
                showToast('PRD carregado com sucesso!', 'success');
            } else {
                showToast(data.message || 'Erro ao carregar PRD', 'error');
            }
        } catch (error) {
            showToast('Erro de conexão ao buscar PRD', 'error');
        } finally {
            hideLoading();
        }
    }

    document.getElementById('generateForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const inputText = document.getElementById('input_text').value;
        const generateBtn = document.getElementById('generateBtn');
        const prdOutput = document.getElementById('prdOutput');
        
        generateBtn.disabled = true;
        generateBtn.innerHTML = '<span class="flex items-center justify-center"><div class="spinner mr-2" style="width: 20px; height: 20px; border-width: 2px;"></div>Gerando PRD...</span>';
        
        try {
            const response = await fetch('/generate-prd', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    input_text: inputText
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                currentPrdContent = data.output;
                document.getElementById('prdContent').innerHTML = marked.parse(data.output);
                prdOutput.classList.remove('hidden');
                prdOutput.scrollIntoView({ behavior: 'smooth' });
                
                showToast(`PRD gerado com sucesso! Créditos restantes: ${data.remaining_credits}`, 'success');
                
                // Update credits display manually instead of reloading
                const creditsDisplay = document.querySelector('.bg-primary-900\\/30 span');
                const creditsCard = document.querySelector('.text-4xl.font-black.text-primary-400');
                if (creditsDisplay) creditsDisplay.textContent = `${data.remaining_credits} créditos`;
                if (creditsCard) creditsCard.textContent = data.remaining_credits;
            } else {
                showToast(data.message || 'Erro ao gerar PRD', 'error');
                if (data.message.includes('credits') || data.message.includes('créditos')) {
                    // Update the form to show purchase button dynamically
                    const form = document.getElementById('generateForm');
                    const errorBox = document.createElement('div');
                    errorBox.className = 'bg-red-900/30 border border-red-700 rounded-2xl p-6 backdrop-blur-sm text-center mt-4';
                    errorBox.innerHTML = `
                        <p class="text-red-300 text-sm font-bold mb-4">⚠️ Seus créditos acabaram.</p>
                        <a href="/checkout" class="inline-flex items-center px-6 py-3 rounded-xl gradient-emerald text-white font-black shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 transition-all transform hover:-translate-y-0.5">
                            Adquirir mais créditos
                        </a>
                    `;
                    form.appendChild(errorBox);
                }
            }
        } catch (error) {
            showToast('Erro de conexão. Tente novamente.', 'error');
        } finally {
            generateBtn.disabled = false;
            generateBtn.innerHTML = '<span class="flex items-center justify-center"><svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>Gerar PRD com IA</span>';
        }
    });

    function copyPrd() {
        copyToClipboard(currentPrdContent);
    }

    // Modal Logic
    async function openTutorial() {
        showLoading();
        try {
            const response = await fetch('/api/tutorial-url');
            const data = await response.json();
            if (data.success) {
                document.getElementById('tutorialIframe').src = data.url;
                document.getElementById('tutorialModal').classList.remove('hidden');
            }
        } catch (e) {
            showToast('Erro ao carregar tutorial', 'error');
        } finally {
            hideLoading();
        }
    }

    function closeTutorial() {
        document.getElementById('tutorialModal').classList.add('hidden');
        document.getElementById('tutorialIframe').src = '';
    }

    function openFeedback() {
        document.getElementById('feedbackModal').classList.remove('hidden');
    }

    function closeFeedback() {
        document.getElementById('feedbackModal').classList.add('hidden');
    }

    document.getElementById('feedbackForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        showLoading();
        try {
            const response = await fetch('/feedback', {
                method: 'POST',
                body: new URLSearchParams(formData)
            });
            const data = await response.json();
            if (data.success) {
                showToast(data.message, 'success');
                closeFeedback();
                e.target.reset();
            } else {
                showToast(data.message, 'error');
            }
        } catch (error) {
            showToast('Erro ao enviar feedback', 'error');
        } finally {
            hideLoading();
        }
    });

    function downloadDocx() {
        const content = document.getElementById('prdContent').innerHTML;
        const filename = "PRD-" + new Date().toISOString().split('T')[0] + ".doc";
        
        // CSS para o Word entender a formatação
        const css = `
            <style>
                @page { size: 21cm 29.7cm; margin: 2cm; }
                body { font-family: 'Arial', sans-serif; font-size: 11pt; line-height: 1.5; color: #000; }
                h1 { font-size: 24pt; color: #10b981; margin-bottom: 20px; text-align: center; }
                h2 { font-size: 18pt; color: #333; margin-top: 30px; border-bottom: 2px solid #10b981; padding-bottom: 5px; }
                h3 { font-size: 14pt; color: #444; margin-top: 20px; font-weight: bold; }
                table { border-collapse: collapse; width: 100%; margin: 20px 0; }
                th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                th { background-color: #f3f4f6; font-weight: bold; color: #111; }
                li { margin-bottom: 5px; }
                p { margin-bottom: 10px; }
            </style>
        `;

        const html = `
            <html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
            <head>
                <meta charset='utf-8'>
                ${css}
            </head>
            <body>
                ${content}
            </body>
            </html>
        `;

        const blob = new Blob(['\ufeff', html], {
            type: 'application/msword'
        });

        // Link de download
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
        
        showToast('Documento gerado com sucesso!', 'success');
    }
</script>

<!-- Marked.js for Markdown parsing -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
