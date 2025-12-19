<?php
$pageTitle = 'Dashboard - AI PRD Generator';
require_once __DIR__ . '/../layouts/header.php';

// User data from controller
$user = $data['user'] ?? [];
$credits = $data['credits'] ?? 0;
$recentPrds = $data['recentPrds'] ?? [];
$totalPrds = $data['totalPrds'] ?? 0;
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="h-10 w-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="ml-3 text-xl font-bold text-gray-900">AI PRD Generator</span>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2 bg-primary-50 px-4 py-2 rounded-lg">
                        <svg class="w-5 h-5 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-semibold text-primary-700"><?= $credits ?> créditos</span>
                    </div>
                    <span class="text-gray-700"><?= htmlspecialchars($user['email']) ?></span>
                    <a href="/logout" class="text-gray-500 hover:text-gray-700 transition">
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
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Créditos Disponíveis</p>
                        <p class="text-3xl font-bold text-primary-600 mt-2"><?= $credits ?></p>
                    </div>
                    <div class="h-12 w-12 bg-primary-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total PRDs Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">PRDs Gerados</p>
                        <p class="text-3xl font-bold text-green-600 mt-2"><?= $totalPrds ?></p>
                    </div>
                    <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Status Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Status</p>
                        <p class="text-lg font-bold text-green-600 mt-2">✓ Ativo</p>
                    </div>
                    <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRD Generator Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Generator Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Gerar Novo PRD</h2>
                    
                    <form id="generateForm" class="space-y-6">
                        <div>
                            <label for="input_text" class="block text-sm font-medium text-gray-700 mb-2">
                                Descreva sua ideia de produto
                            </label>
                            <textarea 
                                id="input_text" 
                                name="input_text" 
                                rows="8" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"
                                placeholder="Ex: Um aplicativo mobile para gerenciamento de tarefas com IA que sugere prioridades baseadas no histórico do usuário..."
                            ></textarea>
                        </div>

                        <button 
                            type="submit" 
                            id="generateBtn"
                            class="w-full bg-gradient-to-r from-primary-600 to-primary-700 text-white font-semibold py-4 px-6 rounded-lg hover:from-primary-700 hover:to-primary-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed"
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
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <p class="text-red-700 text-sm">
                                ⚠️ Você não possui créditos suficientes. Entre em contato com o administrador.
                            </p>
                        </div>
                        <?php endif; ?>
                    </form>

                    <!-- PRD Output -->
                    <div id="prdOutput" class="hidden mt-8 space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-gray-900">PRD Gerado</h3>
                            <div class="flex space-x-2">
                                <button onclick="copyPrd()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Copiar</span>
                                </button>
                                <button onclick="downloadPdf()" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg transition flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span>Baixar PDF</span>
                                </button>
                            </div>
                        </div>
                        <div id="prdContent" class="bg-gray-50 rounded-lg p-6 prose max-w-none border border-gray-200">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent PRDs Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100 sticky top-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">PRDs Recentes</h3>
                    
                    <?php if (empty($recentPrds)): ?>
                        <p class="text-gray-500 text-sm">Nenhum PRD gerado ainda.</p>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach ($recentPrds as $prd): ?>
                                <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition cursor-pointer">
                                    <p class="font-medium text-gray-900 text-sm truncate"><?= htmlspecialchars($prd['title']) ?></p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <?= date('d/m/Y H:i', strtotime($prd['created_at'])) ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- html2pdf library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    let currentPrdContent = '';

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
                
                // Update credits display
                setTimeout(() => location.reload(), 2000);
            } else {
                showToast(data.message || 'Erro ao gerar PRD', 'error');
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

    function downloadPdf() {
        const element = document.getElementById('prdContent');
        const opt = {
            margin: 1,
            filename: 'prd-' + Date.now() + '.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2 },
            jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
        };
        html2pdf().set(opt).from(element).save();
        showToast('PDF gerado com sucesso!', 'success');
    }
</script>

<!-- Marked.js for Markdown parsing -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
