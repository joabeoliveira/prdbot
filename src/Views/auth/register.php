<?php
$pageTitle = 'Criar Conta - PRDBOT';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 gradient-dark">
    <div class="max-w-md w-full space-y-8 fade-in">
        <!-- Logo & Title -->
        <div class="mb-10 text-center animate-slide-in">
            <div class="flex justify-center mb-6">
                <a href="/" class="relative group">
                    <div class="absolute -inset-1 bg-emerald-500 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                    <img src="/assets/img/logo.svg" alt="PRDBOT Logo" class="relative h-20 md:h-24 w-auto">
                </a>
            </div>
            <h2 class="text-4xl font-black text-white tracking-tight mb-2">Comece Gratuitamente</h2>
            <p class="text-zinc-500 font-medium mb-3">Crie sua conta e gere seu primeiro PRD de teste</p>
            <p class="text-sm px-6 py-2 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-bold inline-block">
                ✨ Ganhe 1 crédito grátis ao se cadastrar
            </p>
        </div>

        <!-- Register Form -->
        <div class="glass rounded-3xl shadow-2xl p-8 space-y-6 border border-zinc-800">
            <form id="registerForm" class="space-y-6">
                <!-- Name -->
                <div class="slide-in">
                    <label for="name" class="block text-sm font-semibold text-gray-300 mb-2">
                        Nome Completo
                    </label>
                    <input 
                        id="name" 
                        name="name" 
                        type="text" 
                        required 
                        class="appearance-none relative block w-full px-4 py-3.5 bg-zinc-900 border border-zinc-700 placeholder-gray-500 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 hover:border-zinc-600"
                        placeholder="Seu nome"
                    >
                </div>

                <!-- Email -->
                <div class="slide-in" style="animation-delay: 0.05s">
                    <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">
                        Email Profissional
                    </label>
                    <input 
                        id="email" 
                        name="email" 
                        type="email" 
                        autocomplete="email" 
                        required 
                        class="appearance-none relative block w-full px-4 py-3.5 bg-zinc-900 border border-zinc-700 placeholder-gray-500 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 hover:border-zinc-600"
                        placeholder="seu@pessoal.com ou seu@empresa.com"
                    >
                </div>

                <!-- Phone -->
                <div class="slide-in" style="animation-delay: 0.1s">
                    <label for="phone" class="block text-sm font-semibold text-gray-300 mb-2">
                        Telefone / WhatsApp (Opcional)
                    </label>
                    <input 
                        id="phone" 
                        name="phone" 
                        type="tel" 
                        class="appearance-none relative block w-full px-4 py-3.5 bg-zinc-900 border border-zinc-700 placeholder-gray-500 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 hover:border-zinc-600"
                        placeholder="(00) 00000-0000"
                    >
                </div>

                <!-- Password -->
                <div class="slide-in" style="animation-delay: 0.15s">
                    <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">
                        Crie uma Senha
                    </label>
                    <input 
                        id="password" 
                        name="password" 
                        type="password" 
                        required 
                        class="appearance-none relative block w-full px-4 py-3.5 bg-zinc-900 border border-zinc-700 placeholder-gray-500 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 hover:border-zinc-600"
                        placeholder="Mínimo 6 caracteres"
                    >
                </div>

                <!-- Error Message -->
                <div id="errorMessage" class="hidden bg-red-900/30 border border-red-700 text-red-300 px-4 py-3 rounded-xl text-sm backdrop-blur-sm">
                </div>

                <!-- Submit Button -->
                <div class="slide-in" style="animation-delay: 0.2s">
                    <button 
                        type="submit" 
                        class="group relative w-full flex justify-center py-3.5 px-4 border border-transparent text-sm font-bold rounded-xl text-white gradient-emerald hover:shadow-xl hover:shadow-primary-500/50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98]"
                    >
                        Criar minha conta e testar
                    </button>
                </div>
            </form>

            <div class="text-center pt-4">
                <p class="text-zinc-500 text-sm font-medium">
                    Já tem uma conta? 
                    <a href="/login" class="text-emerald-400 hover:text-emerald-300 font-bold transition-colors">Fazer Login</a>
                </p>
            </div>
        </div>

        <!-- Terms -->
        <p class="text-center text-xs text-gray-600 slide-in" style="animation-delay: 0.4s">
            Ao se cadastrar, você concorda com nossos <a href="#" class="underline">Termos de Uso</a> e <a href="#" class="underline">Política de Privacidade</a>.
        </p>
    </div>
</div>

<script>
    document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const errorDiv = document.getElementById('errorMessage');
        
        errorDiv.classList.add('hidden');
        showLoading();
        
        try {
            const response = await fetch('/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    email: email,
                    password: password,
                    name: document.getElementById('name').value,
                    phone: document.getElementById('phone').value
                })
            });
            
            const data = await response.json();
            hideLoading();
            
            if (data.success) {
                showToast('Conta criada com sucesso! Redirecionando...', 'success');
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);
            } else {
                errorDiv.textContent = data.message || 'Erro ao criar conta';
                errorDiv.classList.remove('hidden');
            }
        } catch (error) {
            hideLoading();
            errorDiv.textContent = 'Erro de conexão. Tente novamente.';
            errorDiv.classList.remove('hidden');
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
