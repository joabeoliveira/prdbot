<?php
$pageTitle = 'Configurações - Admin';
require_once __DIR__ . '/../layouts/header.php';

$settings = $data['settings'] ?? [];
$aiProvider = $settings['ai_provider'] ?? 'openai';
$openaiKey = $settings['openai_key'] ?? '';
$geminiKey = $settings['gemini_key'] ?? '';
$systemPrompt = $settings['system_prompt'] ?? '';
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <!-- Admin Navigation -->
    <nav class="bg-gradient-to-r from-purple-700 to-purple-900 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-8">
                    <div class="flex items-center">
                        <div class="h-10 w-10 bg-white rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-xl font-bold text-white">Admin Panel</span>
                    </div>
                    
                    <div class="hidden md:flex space-x-4">
                        <a href="/admin" class="text-purple-100 hover:text-white hover:bg-purple-800 px-4 py-2 rounded-lg transition font-medium">Dashboard</a>
                        <a href="/admin/settings" class="text-white bg-purple-800 px-4 py-2 rounded-lg font-medium">Configurações</a>
                        <a href="/admin/users" class="text-purple-100 hover:text-white hover:bg-purple-800 px-4 py-2 rounded-lg transition font-medium">Usuários</a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-purple-100">👑 Admin</span>
                    <a href="/logout" class="text-purple-100 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Configurações do Sistema</h1>
            <p class="text-gray-600 mt-2">Configure o provedor de IA e personalize o comportamento do sistema</p>
        </div>

        <!-- Settings Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
            <form id="settingsForm" class="space-y-8">
                <!-- AI Provider Selection -->
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-4">
                        🤖 Provedor de IA
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- OpenAI Option -->
                        <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition hover:shadow-md <?= $aiProvider === 'openai' ? 'border-primary-500 bg-primary-50' : 'border-gray-200' ?>">
                            <input 
                                type="radio" 
                                name="ai_provider" 
                                value="openai" 
                                class="sr-only"
                                <?= $aiProvider === 'openai' ? 'checked' : '' ?>
                                onchange="updateProviderSelection()"
                            >
                            <div class="flex items-center space-x-3">
                                <div class="h-12 w-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <span class="text-2xl">🟢</span>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">OpenAI</p>
                                    <p class="text-xs text-gray-500">GPT-4o-mini</p>
                                </div>
                            </div>
                        </label>

                        <!-- Gemini Option -->
                        <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition hover:shadow-md <?= $aiProvider === 'gemini' ? 'border-primary-500 bg-primary-50' : 'border-gray-200' ?>">
                            <input 
                                type="radio" 
                                name="ai_provider" 
                                value="gemini" 
                                class="sr-only"
                                <?= $aiProvider === 'gemini' ? 'checked' : '' ?>
                                onchange="updateProviderSelection()"
                            >
                            <div class="flex items-center space-x-3">
                                <div class="h-12 w-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <span class="text-2xl">🔵</span>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">Google Gemini</p>
                                    <p class="text-xs text-gray-500">Gemini Pro</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <hr class="border-gray-200">

                <!-- API Keys -->
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-gray-900">🔑 Chaves de API</h3>
                    
                    <!-- OpenAI Key -->
                    <div>
                        <label for="openai_key" class="block text-sm font-medium text-gray-700 mb-2">
                            OpenAI API Key
                        </label>
                        <input 
                            type="password" 
                            id="openai_key" 
                            name="openai_key" 
                            value="<?= htmlspecialchars($openaiKey) ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            placeholder="sk-..."
                        >
                        <p class="mt-1 text-xs text-gray-500">Deixe em branco para manter a chave atual</p>
                    </div>

                    <!-- Gemini Key -->
                    <div>
                        <label for="gemini_key" class="block text-sm font-medium text-gray-700 mb-2">
                            Google Gemini API Key
                        </label>
                        <input 
                            type="password" 
                            id="gemini_key" 
                            name="gemini_key" 
                            value="<?= htmlspecialchars($geminiKey) ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            placeholder="AIza..."
                        >
                        <p class="mt-1 text-xs text-gray-500">Deixe em branco para manter a chave atual</p>
                    </div>
                </div>

                <hr class="border-gray-200">

                <!-- System Prompt -->
                <div>
                    <label for="system_prompt" class="block text-sm font-bold text-gray-900 mb-2">
                        💬 System Prompt (Instruções para IA)
                    </label>
                    <textarea 
                        id="system_prompt" 
                        name="system_prompt" 
                        rows="8" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none font-mono text-sm"
                    ><?= htmlspecialchars($systemPrompt) ?></textarea>
                    <p class="mt-2 text-xs text-gray-500">
                        Este prompt define como a IA deve se comportar ao gerar PRDs. Seja específico sobre estrutura, tom e conteúdo esperado.
                    </p>
                </div>

                <!-- Save Button -->
                <div class="flex justify-end space-x-4">
                    <button 
                        type="button" 
                        onclick="window.location.href='/admin'"
                        class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition font-medium"
                    >
                        Cancelar
                    </button>
                    <button 
                        type="submit" 
                        class="px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-lg hover:from-primary-700 hover:to-primary-800 transition font-semibold shadow-lg hover:shadow-xl"
                    >
                        💾 Salvar Configurações
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Dicas de Configuração</h3>
                    <div class="mt-2 text-sm text-blue-700 space-y-1">
                        <p>• As chaves de API são armazenadas de forma segura no banco de dados</p>
                        <p>• Você pode alternar entre provedores a qualquer momento</p>
                        <p>• O system prompt afeta diretamente a qualidade dos PRDs gerados</p>
                        <p>• Teste diferentes prompts para encontrar o melhor resultado</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    function updateProviderSelection() {
        const radios = document.querySelectorAll('input[name="ai_provider"]');
        radios.forEach(radio => {
            const label = radio.closest('label');
            if (radio.checked) {
                label.classList.add('border-primary-500', 'bg-primary-50');
                label.classList.remove('border-gray-200');
            } else {
                label.classList.remove('border-primary-500', 'bg-primary-50');
                label.classList.add('border-gray-200');
            }
        });
    }

    document.getElementById('settingsForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(e.target);
        
        showLoading();
        
        try {
            const response = await fetch('/admin/settings', {
                method: 'POST',
                body: new URLSearchParams(formData)
            });
            
            const data = await response.json();
            
            hideLoading();
            
            if (data.success) {
                showToast('Configurações salvas com sucesso!', 'success');
                setTimeout(() => {
                    window.location.href = '/admin';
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
