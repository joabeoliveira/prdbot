<?php
$pageTitle = 'Gerenciar Usuários - Admin';
require_once __DIR__ . '/../layouts/header.php';

$users = $data['users'] ?? [];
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
                        <a href="/admin/settings" class="text-purple-100 hover:text-white hover:bg-purple-800 px-4 py-2 rounded-lg transition font-medium">Configurações</a>
                        <a href="/admin/users" class="text-white bg-purple-800 px-4 py-2 rounded-lg font-medium">Usuários</a>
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
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Gerenciar Usuários</h1>
            <p class="text-gray-600 mt-2">Gerencie créditos e status de assinatura dos usuários</p>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <?php if (empty($users)): ?>
                <div class="p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <p class="mt-4 text-gray-500">Nenhum usuário cadastrado</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuário</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Créditos</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cadastro</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($users as $user): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <!-- User Info -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0">
                                                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white font-bold">
                                                    <?= strtoupper(substr($user['email'], 0, 1)) ?>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($user['email']) ?></div>
                                                <div class="text-xs text-gray-500"><?= htmlspecialchars($user['id']) ?></div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Role -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($user['role'] === 'admin'): ?>
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                                👑 Admin
                                            </span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                👤 Subscriber
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Credits -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm font-bold text-gray-900"><?= $user['credits'] ?></span>
                                            <button 
                                                onclick="openCreditsModal('<?= $user['id'] ?>', '<?= htmlspecialchars($user['email']) ?>', <?= $user['credits'] ?>)"
                                                class="text-primary-600 hover:text-primary-800 transition"
                                                title="Editar créditos"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($user['subscription_status'] === 'active'): ?>
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                ✓ Ativo
                                            </span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                ✗ Inativo
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Created At -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <?php if ($user['role'] !== 'admin'): ?>
                                            <button 
                                                onclick="toggleUserStatus('<?= $user['id'] ?>', '<?= $user['subscription_status'] ?>')"
                                                class="<?= $user['subscription_status'] === 'active' ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900' ?> transition"
                                            >
                                                <?= $user['subscription_status'] === 'active' ? '🔒 Bloquear' : '🔓 Ativar' ?>
                                            </button>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Credits Modal -->
<div id="creditsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4">
        <h3 class="text-2xl font-bold text-gray-900 mb-4">Gerenciar Créditos</h3>
        
        <div class="mb-6">
            <p class="text-sm text-gray-600">Usuário:</p>
            <p class="font-semibold text-gray-900" id="modalUserEmail"></p>
        </div>

        <div class="mb-6">
            <p class="text-sm text-gray-600">Créditos Atuais:</p>
            <p class="text-3xl font-bold text-primary-600" id="modalCurrentCredits"></p>
        </div>

        <form id="creditsForm" class="space-y-4">
            <input type="hidden" id="modalUserId" name="user_id">
            
            <div>
                <label for="creditsAction" class="block text-sm font-medium text-gray-700 mb-2">
                    Ação
                </label>
                <select 
                    id="creditsAction" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                >
                    <option value="add">➕ Adicionar Créditos</option>
                    <option value="set">📝 Definir Créditos</option>
                </select>
            </div>

            <div>
                <label for="creditsAmount" class="block text-sm font-medium text-gray-700 mb-2">
                    Quantidade
                </label>
                <input 
                    type="number" 
                    id="creditsAmount" 
                    name="amount" 
                    min="0" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                    placeholder="10"
                >
            </div>

            <div class="flex space-x-3 pt-4">
                <button 
                    type="button" 
                    onclick="closeCreditsModal()"
                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition font-medium"
                >
                    Cancelar
                </button>
                <button 
                    type="submit"
                    class="flex-1 px-4 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-lg hover:from-primary-700 hover:to-primary-800 transition font-semibold shadow-lg"
                >
                    Salvar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreditsModal(userId, email, currentCredits) {
        document.getElementById('modalUserId').value = userId;
        document.getElementById('modalUserEmail').textContent = email;
        document.getElementById('modalCurrentCredits').textContent = currentCredits;
        document.getElementById('creditsAmount').value = '';
        document.getElementById('creditsModal').classList.remove('hidden');
    }

    function closeCreditsModal() {
        document.getElementById('creditsModal').classList.add('hidden');
    }

    document.getElementById('creditsForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const userId = document.getElementById('modalUserId').value;
        const action = document.getElementById('creditsAction').value;
        const amount = parseInt(document.getElementById('creditsAmount').value);
        
        if (amount < 0) {
            showToast('Quantidade inválida', 'error');
            return;
        }

        showLoading();
        
        try {
            const endpoint = action === 'add' ? '/admin/add-credits' : '/admin/set-credits';
            
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    user_id: userId,
                    [action === 'add' ? 'amount' : 'credits']: amount
                })
            });
            
            const data = await response.json();
            
            hideLoading();
            closeCreditsModal();
            
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || 'Erro ao atualizar créditos', 'error');
            }
        } catch (error) {
            hideLoading();
            closeCreditsModal();
            showToast('Erro de conexão. Tente novamente.', 'error');
        }
    });

    async function toggleUserStatus(userId, currentStatus) {
        const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
        const action = newStatus === 'active' ? 'ativar' : 'bloquear';
        
        if (!confirm(`Tem certeza que deseja ${action} este usuário?`)) {
            return;
        }

        showLoading();
        
        try {
            const response = await fetch('/admin/update-user-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    user_id: userId,
                    status: newStatus
                })
            });
            
            const data = await response.json();
            
            hideLoading();
            
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || 'Erro ao atualizar status', 'error');
            }
        } catch (error) {
            hideLoading();
            showToast('Erro de conexão. Tente novamente.', 'error');
        }
    }

    // Close modal on outside click
    document.getElementById('creditsModal').addEventListener('click', (e) => {
        if (e.target.id === 'creditsModal') {
            closeCreditsModal();
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
