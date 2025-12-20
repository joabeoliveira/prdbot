<?php
$pageTitle = 'Configurações - Admin';
require_once __DIR__ . '/../layouts/header.php';

$settings = $data['settings'] ?? [];
$aiProvider = $settings['ai_provider'] ?? 'openai';
$openaiKey = $settings['openai_key'] ?? '';
$geminiKey = $settings['gemini_key'] ?? '';
$systemPrompt = $settings['system_prompt'] ?? '';
$tutorialVideoUrl = $settings['tutorial_video_url'] ?? '';
$feedbacks = $data['feedbacks'] ?? [];
?>

<div class="min-h-screen gradient-dark flex flex-col md:flex-row">
    <!-- Sidebar Admin -->
    <aside class="w-full md:w-64 glass border-r border-zinc-800 p-6 md:h-screen sticky top-0 flex flex-col">
        <div class="flex items-center mb-10">
            <img src="/assets/img/logo.svg" alt="PRDBOT" class="h-10 w-auto">
        </div>

        <nav class="space-y-4 flex-1">
            <a href="/admin/dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-zinc-900 hover:text-white transition-all border border-transparent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="/admin/users" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-zinc-900 hover:text-white transition-all border border-transparent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Usuários</span>
            </a>
            <a href="/admin/settings" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-emerald-900/30 text-emerald-400 font-bold border border-emerald-700/30">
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
                <h1 class="text-4xl font-black text-white tracking-tight">Configurações do Sistema</h1>
                <p class="text-gray-500 font-medium mt-1">Gerencie chaves de API, provedores de IA e diretrizes de prompt</p>
            </div>
            <div class="flex items-center space-x-4 glass p-2 rounded-2xl border border-zinc-800">
                <div class="bg-zinc-800 p-2 rounded-xl text-primary-400 font-bold text-xs uppercase">System Engine</div>
            </div>
        </header>

        <!-- Settings Content -->
        <div class="max-w-4xl">
            <div class="glass rounded-[2.5rem] border border-zinc-800 p-10 shadow-2xl slide-in">
                <form id="settingsForm" class="space-y-10">
                    <!-- AI Provider Selection -->
                    <div>
                        <label class="block text-xs font-black text-zinc-500 uppercase tracking-widest mb-6 px-1">
                            🤖 Motor de Inteligência Artificial
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- OpenAI Option -->
                            <label class="relative group cursor-pointer">
                                <input 
                                    type="radio" 
                                    name="ai_provider" 
                                    value="openai" 
                                    class="sr-only peer"
                                    <?= $aiProvider === 'openai' ? 'checked' : '' ?>
                                    onchange="updateProviderSelection()"
                                >
                                <div class="p-6 bg-zinc-950 border-2 border-zinc-900 rounded-[2rem] transition-all peer-checked:border-emerald-500/50 peer-checked:bg-emerald-950/20 group-hover:border-zinc-700">
                                    <div class="flex items-center space-x-4">
                                        <div class="h-14 w-14 bg-zinc-900 rounded-2xl flex items-center justify-center border border-zinc-800 group-hover:bg-zinc-800 transition-colors">
                                            <span class="text-2xl">🟢</span>
                                        </div>
                                        <div>
                                            <p class="font-black text-white text-lg">OpenAI</p>
                                            <p class="text-xs font-bold text-zinc-500 uppercase tracking-tighter">GPT-4o-mini</p>
                                        </div>
                                    </div>
                                    <div class="absolute top-4 right-4 h-6 w-6 rounded-full border-2 border-zinc-800 flex items-center justify-center peer-checked:bg-emerald-500 peer-checked:border-emerald-500">
                                        <svg class="h-4 w-4 text-white opacity-0 peer-checked:opacity-100" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    </div>
                                </div>
                            </label>

                            <!-- Gemini Option -->
                            <label class="relative group cursor-pointer">
                                <input 
                                    type="radio" 
                                    name="ai_provider" 
                                    value="gemini" 
                                    class="sr-only peer"
                                    <?= $aiProvider === 'gemini' ? 'checked' : '' ?>
                                    onchange="updateProviderSelection()"
                                >
                                <div class="p-6 bg-zinc-950 border-2 border-zinc-900 rounded-[2rem] transition-all peer-checked:border-emerald-500/50 peer-checked:bg-emerald-950/20 group-hover:border-zinc-700">
                                    <div class="flex items-center space-x-4">
                                        <div class="h-14 w-14 bg-zinc-900 rounded-2xl flex items-center justify-center border border-zinc-800 group-hover:bg-zinc-800 transition-colors">
                                            <span class="text-2xl">🔵</span>
                                        </div>
                                        <div>
                                            <p class="font-black text-white text-lg">Google Gemini</p>
                                            <p class="text-xs font-bold text-zinc-500 uppercase tracking-tighter">Gemini Pro</p>
                                        </div>
                                    </div>
                                    <div class="absolute top-4 right-4 h-6 w-6 rounded-full border-2 border-zinc-800 flex items-center justify-center peer-checked:bg-emerald-500 peer-checked:border-emerald-500">
                                        <svg class="h-4 w-4 text-white opacity-0 peer-checked:opacity-100" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- API Keys Section -->
                    <div class="space-y-8">
                        <h3 class="text-xl font-black text-white px-1">🔑 Credenciais de API</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- OpenAI Key -->
                            <div class="space-y-3">
                                <label for="openai_key" class="block text-xs font-black text-zinc-500 uppercase tracking-widest px-1">
                                    OpenAI API Key
                                </label>
                                <input 
                                    type="password" 
                                    id="openai_key" 
                                    name="openai_key" 
                                    value="<?= htmlspecialchars($openaiKey) ?>"
                                    class="w-full px-5 py-4 bg-zinc-950 border border-zinc-900 text-white rounded-2xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all placeholder-zinc-800 font-bold"
                                    placeholder="sk-••••••••••••••••••••"
                                >
                            </div>

                            <!-- Gemini Key -->
                            <div class="space-y-3">
                                <label for="gemini_key" class="block text-xs font-black text-zinc-500 uppercase tracking-widest px-1">
                                    Google Gemini Key
                                </label>
                                <input 
                                    type="password" 
                                    id="gemini_key" 
                                    name="gemini_key" 
                                    value="<?= htmlspecialchars($geminiKey) ?>"
                                    class="w-full px-5 py-4 bg-zinc-950 border border-zinc-900 text-white rounded-2xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all placeholder-zinc-800 font-bold"
                                    placeholder="AIza••••••••••••••••••••"
                                >
                            </div>
                        </div>
                        <p class="text-[10px] font-black text-zinc-600 uppercase tracking-widest px-1">🔒 Deixe o campo em branco se não desejar atualizar a chave atual.</p>
                    </div>

                    <!-- System Prompt -->
                    <div class="space-y-4">
                        <label for="system_prompt" class="block text-xs font-black text-zinc-500 uppercase tracking-widest px-1">
                            💬 System Prompt (Cérebro da IA)
                        </label>
                        <textarea 
                            id="system_prompt" 
                            name="system_prompt" 
                            rows="10" 
                            required
                            class="w-full px-6 py-6 bg-zinc-950 border border-zinc-900 text-gray-300 rounded-[2rem] focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none font-mono text-sm leading-relaxed hover:border-zinc-800 transition-colors"
                            placeholder="Defina as instruções mestras para a geração dos PRDs..."
                        ><?= htmlspecialchars($systemPrompt) ?></textarea>
                        <p class="text-[10px] font-bold text-zinc-600 px-2">
                            A estrutura e tom do PRD gerado dependem diretamente destas instruções. Use Markdown no prompt para melhores resultados.
                        </p>
                    </div>

                    <!-- Tutorial Video URL -->
                    <div class="space-y-4">
                        <label for="tutorial_video_url" class="block text-xs font-black text-zinc-500 uppercase tracking-widest px-1">
                            🎥 URL do Vídeo Tutorial (YouTube Embed)
                        </label>
                        <input 
                            type="url" 
                            id="tutorial_video_url" 
                            name="tutorial_video_url" 
                            value="<?= htmlspecialchars($tutorialVideoUrl) ?>"
                            class="w-full px-5 py-4 bg-zinc-950 border border-zinc-900 text-white rounded-2xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all font-bold"
                            placeholder="https://www.youtube.com/embed/..."
                        >
                        <p class="text-[10px] font-bold text-zinc-600 px-2">
                            Use o link de "Incorporar" (embed) do YouTube para que o vídeo carregue corretamente no sistema.
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-6 border-t border-zinc-900">
                        <div class="flex items-center text-primary-400">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span class="text-xs font-black uppercase tracking-[0.2em]">Configuração Segura</span>
                        </div>
                        <div class="flex space-x-4">
                            <button 
                                type="button" 
                                onclick="window.location.href='/admin/dashboard'"
                                class="px-8 py-4 bg-zinc-900 border border-zinc-800 rounded-2xl text-zinc-500 font-black uppercase tracking-widest text-[10px] hover:bg-zinc-800 hover:text-white transition-all"
                            >
                                Descartar
                            </button>
                            <button 
                                type="submit" 
                                class="px-10 py-4 gradient-emerald text-white rounded-2xl font-black uppercase tracking-widest text-[10px] hover:shadow-2xl hover:shadow-emerald-900/40 transition-all transform hover:scale-[1.02]"
                            >
                                Aplicar Alterações
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Pro Tips -->
            <div class="mt-8 glass rounded-3xl p-8 border border-zinc-800 slide-in" style="animation-delay: 0.1s">
                <div class="flex items-start space-x-6">
                    <div class="h-12 w-12 bg-zinc-900 rounded-2xl border border-zinc-800 flex items-center justify-center shrink-0">
                        <svg class="h-6 w-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-white font-black uppercase tracking-widest text-xs mb-3">Dicas de Engenharia de Prompt</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-4 bg-zinc-950/50 rounded-xl border border-zinc-900">
                                <p class="text-[10px] font-black text-zinc-600 uppercase tracking-widest mb-1">Estrutura</p>
                                <p class="text-xs text-zinc-400 font-medium leading-relaxed">Defina claramente as seções do PRD (Resumo, User Stories, Requisitos Técnicos, etc).</p>
                            </div>
                            <div class="p-4 bg-zinc-950/50 rounded-xl border border-zinc-900">
                                <p class="text-[10px] font-black text-zinc-600 uppercase tracking-widest mb-1">Tone & Voice</p>
                                <p class="text-xs text-zinc-400 font-medium leading-relaxed">Instrua a IA a ser profissional, objetiva e focada em resultados de produto.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                    </div>
                </div>
            </div>

            <!-- Feedbacks Section -->
            <div class="mt-8 glass rounded-[2.5rem] p-10 border border-zinc-800 slide-in shadow-2xl" style="animation-delay: 0.2s">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-black text-white">Sugestões e Críticas</h2>
                    <div class="bg-zinc-800 px-4 py-2 rounded-xl text-primary-400 text-sm font-bold border border-zinc-700">Recent Feedbacks</div>
                </div>
                
                <?php if (empty($feedbacks)): ?>
                    <p class="text-zinc-600 font-bold text-center py-10">Nenhum feedback registrado até o momento.</p>
                <?php else: ?>
                    <div class="space-y-6">
                        <?php foreach ($feedbacks as $fb): ?>
                            <div class="bg-zinc-950/50 p-6 rounded-3xl border border-zinc-900 hover:border-zinc-800 transition-colors">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center space-x-3">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest <?= $fb['type'] === 'complaint' ? 'bg-red-900/30 text-red-500 border border-red-700/30' : 'bg-emerald-900/30 text-emerald-500 border border-emerald-700/30' ?>">
                                            <?= $fb['type'] === 'suggestion' ? 'Sugestão' : ($fb['type'] === 'complaint' ? 'Crítica' : 'Outro') ?>
                                        </span>
                                        <span class="text-zinc-500 text-xs font-bold"><?= htmlspecialchars($fb['user_email'] ?? 'Usuário Anônimo') ?></span>
                                    </div>
                                    <span class="text-zinc-600 text-[10px] font-black"><?= date('d/m/Y H:i', strtotime($fb['created_at'])) ?></span>
                                </div>
                                <p class="text-zinc-300 text-sm leading-relaxed"><?= nl2br(htmlspecialchars($fb['message'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<script>
    function updateProviderSelection() {
        // Handled by Peer selectors in Tailwind
    }

    document.getElementById('settingsForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(e.target);
        
        showLoading();
        
        try {
            const response = await fetch('/admin/settings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(formData)
            });
            
            const data = await response.json();
            
            hideLoading();
            
            if (data.success) {
                showToast('Configurações salvas com sucesso!', 'success');
                setTimeout(() => {
                    window.location.href = '/admin/dashboard';
                }, 1500);
            } else {
                showToast(data.message || 'Erro ao salvar configurações', 'error');
            }
        } catch (error) {
            hideLoading();
            showToast('Erro de conexão. Tente novamente.', 'error');
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
