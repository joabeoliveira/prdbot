<?php
$pageTitle = 'Gerenciar Usuários - Admin';
require_once __DIR__ . '/../layouts/header.php';

$users = $data['users'] ?? [];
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
            <a href="/admin/dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-zinc-900 hover:text-white transition-all border border-transparent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="/admin/users" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-emerald-900/30 text-emerald-400 font-bold border border-emerald-700/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Usuários</span>
            </a>
            <a href="/admin/settings" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-zinc-900 hover:text-white transition-all border border-transparent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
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
                <h1 class="text-4xl font-black text-white tracking-tight">Gerenciar Usuários</h1>
                <p class="text-gray-500 font-medium mt-1">Controle de acessos, créditos e status do sistema</p>
            </div>
            <div class="flex items-center space-x-4 glass p-2 rounded-2xl border border-zinc-800">
                <div class="bg-zinc-800 p-2 rounded-xl text-primary-400 font-bold text-xs uppercase">Users Management</div>
            </div>
        </header>

        <!-- Users Table -->
        <div class="glass rounded-[2.5rem] border border-zinc-800 overflow-hidden shadow-2xl slide-in">
            <?php if (empty($users)): ?>
                <div class="p-20 text-center">
                    <div class="h-20 w-20 bg-zinc-900 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-zinc-800">
                        <svg class="h-10 w-10 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <p class="text-gray-500 font-bold text-lg">Nenhum usuário cadastrado</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-zinc-900/50">
                            <tr class="text-gray-500 text-xs font-black uppercase tracking-[0.2em] border-b border-zinc-800">
                                <th class="px-8 py-6">Usuário</th>
                                <th class="px-8 py-6">Role</th>
                                <th class="px-8 py-6 text-center">Créditos</th>
                                <th class="px-8 py-6">Status</th>
                                <th class="px-8 py-6">Cadastro</th>
                                <th class="px-8 py-6 text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-300 divide-y divide-zinc-800/50">
                            <?php foreach ($users as $user): ?>
                                <tr class="hover:bg-zinc-800/20 transition-colors group">
                                    <!-- User Info -->
                                    <td class="px-8 py-6">
                                        <div class="flex items-center">
                                            <div class="h-12 w-12 flex-shrink-0">
                                                <div class="h-12 w-12 rounded-2xl gradient-emerald flex items-center justify-center text-white font-black text-lg shadow-lg">
                                                    <?= strtoupper(substr($user['email'], 0, 1)) ?>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-base font-black text-white group-hover:text-primary-400 transition-colors"><?= htmlspecialchars($user['email']) ?></div>
                                                <div class="text-[10px] font-black text-zinc-600 tracking-widest uppercase mt-1"><?= htmlspecialchars($user['id']) ?></div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Role -->
                                    <td class="px-8 py-6">
                                        <?php if ($user['role'] === 'admin'): ?>
                                            <span class="px-4 py-1.5 inline-flex text-[10px] font-black uppercase tracking-widest rounded-full bg-primary-900/30 text-primary-400 border border-primary-700/30">
                                                👑 Admin
                                            </span>
                                        <?php else: ?>
                                            <span class="px-4 py-1.5 inline-flex text-[10px] font-black uppercase tracking-widest rounded-full bg-zinc-800 text-zinc-400 border border-zinc-700">
                                                👤 User
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Credits -->
                                    <td class="px-8 py-6 text-center">
                                        <div class="flex items-center justify-center space-x-3">
                                            <span class="text-lg font-black text-white"><?= $user['credits'] ?></span>
                                            <button 
                                                onclick="openCreditsModal('<?= $user['id'] ?>', '<?= htmlspecialchars($user['email']) ?>', <?= $user['credits'] ?>)"
                                                class="h-8 w-8 rounded-lg bg-zinc-800 border border-zinc-700 text-primary-400 hover:bg-zinc-700 hover:text-white transition-all flex items-center justify-center"
                                                title="Editar créditos"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-8 py-6">
                                        <?php if ($user['subscription_status'] === 'active'): ?>
                                            <span class="px-4 py-1.5 inline-flex text-[10px] font-black uppercase tracking-widest rounded-full bg-emerald-900/30 text-emerald-400 border border-emerald-700/30">
                                                ✓ Ativo
                                            </span>
                                        <?php else: ?>
                                            <span class="px-4 py-1.5 inline-flex text-[10px] font-black uppercase tracking-widest rounded-full bg-red-900/30 text-red-400 border border-red-700/30">
                                                ✗ Bloqueado
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Created At -->
                                    <td class="px-8 py-6 text-sm font-bold text-zinc-500">
                                        <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-8 py-6 text-right">
                                        <?php if ($user['role'] !== 'admin'): ?>
                                            <button 
                                                onclick="toggleUserStatus('<?= $user['id'] ?>', '<?= $user['subscription_status'] ?>')"
                                                class="px-4 py-2 rounded-xl border font-black text-[10px] uppercase tracking-widest transition-all <?= $user['subscription_status'] === 'active' ? 'border-red-900/50 text-red-500 hover:bg-red-900/20' : 'border-emerald-900/50 text-emerald-500 hover:bg-emerald-900/20' ?>"
                                            >
                                                <?= $user['subscription_status'] === 'active' ? '🔒 Bloquear' : '🔓 Ativar' ?>
                                            </button>
                                        <?php else: ?>
                                            <span class="text-zinc-700 text-[10px] font-black uppercase tracking-widest">Master Admin</span>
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
<div id="creditsModal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-md flex items-center justify-center z-50 p-4">
    <div class="glass rounded-[2.5rem] shadow-2xl p-10 max-w-md w-full border border-zinc-800 fade-in">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-2xl font-black text-white tracking-tight">Gerenciar Créditos</h3>
            <button onclick="closeCreditsModal()" class="text-zinc-500 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        
        <div class="bg-zinc-950 p-6 rounded-2xl border border-zinc-900 mb-8 space-y-4">
            <div>
                <p class="text-[10px] font-black text-zinc-600 uppercase tracking-widest mb-1">Usuário selecionado</p>
                <p class="font-bold text-white truncate" id="modalUserEmail"></p>
            </div>
            <div>
                <p class="text-[10px] font-black text-zinc-600 uppercase tracking-widest mb-1">Saldo Atual</p>
                <p class="text-4xl font-black text-primary-400" id="modalCurrentCredits"></p>
            </div>
        </div>

        <form id="creditsForm" class="space-y-6">
            <input type="hidden" id="modalUserId" name="user_id">
            
            <div>
                <label for="creditsAction" class="block text-xs font-black text-zinc-500 uppercase tracking-widest mb-3">
                    O que deseja fazer?
                </label>
                <select 
                    id="creditsAction" 
                    class="w-full px-5 py-4 bg-zinc-900 border border-zinc-800 text-white rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent font-bold appearance-none transition-all"
                >
                    <option value="add">➕ Adicionar Créditos</option>
                    <option value="set">📝 Definir Valor Exato</option>
                </select>
            </div>

            <div>
                <label for="creditsAmount" class="block text-xs font-black text-zinc-500 uppercase tracking-widest mb-3">
                    Quantidade de Créditos
                </label>
                <input 
                    type="number" 
                    id="creditsAmount" 
                    name="amount" 
                    min="0" 
                    required
                    class="w-full px-5 py-4 bg-zinc-900 border border-zinc-800 text-white rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent font-black text-2xl placeholder-zinc-700 transition-all"
                    placeholder="Ex: 50"
                >
            </div>

            <div class="grid grid-cols-2 gap-4 pt-4">
                <button 
                    type="button" 
                    onclick="closeCreditsModal()"
                    class="px-6 py-4 bg-zinc-800 border border-zinc-700 rounded-2xl text-zinc-400 font-black uppercase tracking-widest text-[10px] hover:bg-zinc-700 hover:text-white transition-all"
                >
                    Cancelar
                </button>
                <button 
                    type="submit"
                    class="px-6 py-4 gradient-emerald text-white rounded-2xl font-black uppercase tracking-widest text-[10px] hover:shadow-xl hover:shadow-emerald-900/30 transition-all transform hover:scale-[1.02]"
                >
                    Salvar Alterações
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
        const amountValue = document.getElementById('creditsAmount').value;
        const amount = parseInt(amountValue);
        
        if (isNaN(amount) || amount < 0) {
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
        const actionText = newStatus === 'active' ? 'ativar' : 'bloquear';
        
        if (!confirm(`Tem certeza que deseja ${actionText} este usuário?`)) {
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
