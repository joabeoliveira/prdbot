    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>
    
    <!-- Global JavaScript -->
    <script>
        // Global Fetch Interceptor for CSRF
        const originalFetch = window.fetch;
        window.fetch = async (...args) => {
            let [resource, config] = args;
            if (!config) config = {};
            if (!config.headers) config.headers = {};

            const method = config.method ? config.method.toUpperCase() : 'GET';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            if (['POST', 'PUT', 'DELETE', 'PATCH'].includes(method) && csrfToken) {
                if (config.headers instanceof Headers) {
                    config.headers.set('X-CSRF-TOKEN', csrfToken);
                } else {
                    config.headers['X-CSRF-TOKEN'] = csrfToken;
                }
            }
            return originalFetch(resource, config);
        };

        // UI Helpers
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            const bgColor = type === 'success' ? 'bg-primary-600' : 
                           type === 'error' ? 'bg-red-600' : 
                           type === 'warning' ? 'bg-yellow-600' : 'bg-blue-600';
            
            toast.className = `${bgColor} text-white px-6 py-4 rounded-xl shadow-2xl fade-in flex items-center space-x-3 max-w-md border border-white/10 backdrop-blur-sm`;
            toast.innerHTML = `
                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="font-medium">${message}</span>
            `;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                toast.style.transition = 'all 0.3s ease-out';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
        
        // Loading overlay
        function showLoading() {
            const overlay = document.createElement('div');
            overlay.id = 'loading-overlay';
            overlay.className = 'fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50';
            overlay.innerHTML = `
                <div class="glass rounded-2xl p-8 flex flex-col items-center space-y-4 border border-zinc-700">
                    <div class="spinner"></div>
                    <p class="text-gray-200 font-semibold">Processando...</p>
                </div>
            `;
            document.body.appendChild(overlay);
        }
        
        function hideLoading() {
            const overlay = document.getElementById('loading-overlay');
            if (overlay) overlay.remove();
        }
        
        // Copy to clipboard
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                showToast('Copiado para a área de transferência!', 'success');
            }).catch(() => {
                showToast('Erro ao copiar', 'error');
            });
        }
    </script>
</body>
</html>
