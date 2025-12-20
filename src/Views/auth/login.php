<?php
$pageTitle = 'Login - AI PRD Generator';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 gradient-dark">
    <div class="max-w-md w-full space-y-8 fade-in">
        <!-- Logo & Title -->
            <div class="mb-10 text-center animate-slide-in">
                <div class="flex justify-center mb-6">
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-emerald-500 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                        <img src="/assets/img/logo.svg" alt="PRDBOT Logo" class="relative h-20 md:h-24 w-auto">
                    </div>
                </div>
                <h2 class="text-4xl font-black text-white tracking-tight mb-2">Bem-vindo de volta</h2>
                <p class="text-zinc-500 font-medium mb-3">Acesse sua conta para gerar novos PRDs</p>
                <p class="text-base text-gray-400 font-medium">
                    Gere PRDs profissionais com Inteligência Artificial
                </p>
            </div>

        <!-- Login Form -->
        <div class="glass rounded-3xl shadow-2xl p-8 space-y-6 border border-zinc-800">
            <form id="loginForm" class="space-y-6">
                <!-- Email -->
                <div class="slide-in">
                    <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">
                        Email
                    </label>
                    <input 
                        id="email" 
                        name="email" 
                        type="email" 
                        autocomplete="email" 
                        required 
                        class="appearance-none relative block w-full px-4 py-3.5 bg-zinc-900 border border-zinc-700 placeholder-gray-500 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 hover:border-zinc-600"
                        placeholder="seu@email.com"
                    >
                </div>

                <!-- Password -->
                <div class="slide-in" style="animation-delay: 0.1s">
                    <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">
                        Senha
                    </label>
                    <input 
                        id="password" 
                        name="password" 
                        type="password" 
                        autocomplete="current-password" 
                        required 
                        class="appearance-none relative block w-full px-4 py-3.5 bg-zinc-900 border border-zinc-700 placeholder-gray-500 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200 hover:border-zinc-600"
                        placeholder="••••••••"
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
                        <span class="absolute left-0 inset-y-0 flex items-center pl-4">
                            <svg class="h-5 w-5 text-white/80 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        Entrar
                    </button>
                </div>
            </form>

            <!-- Info Box -->
            <div class="bg-primary-900/20 border border-primary-700/30 rounded-xl p-4 backdrop-blur-sm slide-in" style="animation-delay: 0.3s">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-bold text-primary-300">
                            Credenciais Padrão
                        </h3>
                        <div class="mt-2 text-sm text-primary-200/80">
                            <p><strong class="text-primary-300">Email:</strong> admin@prdbot.com</p>
                            <p><strong class="text-primary-300">Senha:</strong> admin123</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center pt-2">
                <p class="text-zinc-500 text-sm font-medium">
                    Ainda não tem conta? 
                    <a href="/register" class="text-emerald-400 hover:text-emerald-300 font-bold transition-colors">Criar conta gratuita</a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-sm text-gray-500 slide-in" style="animation-delay: 0.4s">
            Desenvolvido com <span class="text-red-500">❤️</span> usando PHP + IA
        </p>
    </div>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const errorDiv = document.getElementById('errorMessage');
        
        // Hide previous errors
        errorDiv.classList.add('hidden');
        
        // Show loading
        showLoading();
        
        try {
            const response = await fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    email: email,
                    password: password
                })
            });
            
            const data = await response.json();
            
            hideLoading();
            
            if (data.success) {
                showToast('Login realizado com sucesso!', 'success');
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 500);
            } else {
                errorDiv.textContent = data.message || 'Erro ao fazer login';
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
