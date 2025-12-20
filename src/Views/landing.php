<?php
$pageTitle = 'PRDBOT - Transforme ideias em PRDs Profissionais com IA';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="min-h-screen gradient-dark text-white overflow-x-hidden">
    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass border-b border-zinc-800 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <img src="/assets/img/logo.svg" alt="PRDBOT" class="h-10 w-auto">
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-gray-400 hover:text-emerald-400 transition-colors font-medium">Recursos</a>
                    <a href="#solutions" class="text-gray-400 hover:text-emerald-400 transition-colors font-medium">Soluções</a>
                    <a href="#pricing" class="text-gray-400 hover:text-emerald-400 transition-colors font-medium">Preços</a>
                    <a href="/login" class="px-6 py-2.5 rounded-xl border border-zinc-700 hover:bg-zinc-800 transition-all font-bold">Login</a>
                    <a href="/register" class="px-6 py-2.5 rounded-xl gradient-emerald text-white font-bold shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 transition-all transform hover:-translate-y-0.5">Começar Agora</a>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button class="p-2 rounded-lg text-gray-400 hover:bg-zinc-800">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor font-medium font-bold">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 md:pt-48 md:pb-32 overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-emerald-500/10 blur-[120px] rounded-full animate-pulse"></div>
            <div class="absolute bottom-[10%] right-[-10%] w-[30%] h-[30%] bg-blue-500/10 blur-[120px] rounded-full animate-pulse" style="animation-delay: 2s"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-center lg:text-left animate-slide-in">
                    <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold uppercase tracking-widest mb-6">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span>IA de Próxima Geração</span>
                    </div>
                    <h1 class="text-5xl md:text-7xl font-black leading-tight mb-8">
                        Documente seu MVP em <span class="gradient-text gradient-emerald">Segundos</span>
                    </h1>
                    <p class="text-xl text-zinc-400 mb-10 max-w-2xl mx-auto lg:mx-0 font-medium leading-relaxed">
                        Transforme briefings simples em Documentos de Requisitos de Produto (PRDs) profissionais. Ideal para Servidores Públicos, Fornecedores e entusiastas do Vibe Coding.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start space-y-4 sm:space-y-0 sm:space-x-6">
                        <a href="/register" class="w-full sm:w-auto px-8 py-4 rounded-2xl gradient-emerald text-white font-black text-lg shadow-2xl shadow-emerald-500/30 hover:shadow-emerald-500/50 transition-all transform hover:-translate-y-1 text-center">
                            Gerar meu primeiro PRD
                        </a>
                        <a href="#features" class="w-full sm:w-auto px-8 py-4 rounded-2xl border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-800 transition-all font-bold text-center">
                            Ver como funciona
                        </a>
                    </div>
                    <div class="mt-10 flex items-center justify-center lg:justify-start space-x-4 text-sm text-zinc-500 font-medium">
                        <div class="flex -space-x-2">
                            <img class="w-8 h-8 rounded-full border-2 border-zinc-950" src="https://ui-avatars.com/api/?name=User+1&background=random" alt="">
                            <img class="w-8 h-8 rounded-full border-2 border-zinc-950" src="https://ui-avatars.com/api/?name=User+2&background=random" alt="">
                            <img class="w-8 h-8 rounded-full border-2 border-zinc-950" src="https://ui-avatars.com/api/?name=User+3&background=random" alt="">
                        </div>
                        <p>+500 PRDs gerados esta semana</p>
                    </div>
                </div>
                <div class="relative animate-float lg:block">
                    <!-- Futuristic Robot Image will be here -->
                    <div class="relative z-10 rounded-3xl border border-zinc-800 overflow-hidden shadow-2xl group">
                        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent opacity-40"></div>
                        <div class="aspect-square bg-zinc-900 flex items-center justify-center group-hover:scale-105 transition-transform duration-700">
                             <img src="/assets/img/hero_prd.png" alt="Futuristic AI Interface" class="object-cover w-full h-full group-hover:opacity-100 transition-opacity">
                        </div>
                        <!-- UI Elements Overlays -->
                        <div class="absolute top-10 right-10 glass p-4 rounded-2xl shadow-2xl animate-pulse">
                            <div class="flex items-center space-x-3">
                                <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                                <span class="text-xs font-bold uppercase tracking-widest text-emerald-400">Gerando...</span>
                            </div>
                        </div>
                        <div class="absolute bottom-10 left-10 glass p-4 rounded-2xl shadow-2xl">
                             <div class="space-y-2">
                                <div class="h-2 w-32 bg-zinc-800 rounded-full"></div>
                                <div class="h-2 w-20 bg-zinc-800 rounded-full"></div>
                                <div class="h-2 w-24 gradient-emerald rounded-full"></div>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners / Credibility -->
    <section class="py-10 border-y border-zinc-900 bg-zinc-950/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-xs font-bold text-zinc-600 uppercase tracking-[0.5em] mb-8">Utilizado por profissionais de elite</p>
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16 opacity-40 grayscale hover:grayscale-0 transition-all duration-500">
                <span class="text-xl font-black text-white italic">GOV TECH</span>
                <span class="text-xl font-black text-white">VIBE CODING</span>
                <span class="text-xl font-black text-white italic underline">SaaS BUILDER</span>
                <span class="text-xl font-black text-white">MVP MASTER</span>
            </div>
        </div>
    </section>

    <!-- Product Preview Section -->
    <section class="py-20 md:py-32 bg-zinc-950/50 relative overflow-hidden">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full -z-10">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[60%] h-[60%] bg-emerald-500/5 blur-[120px] rounded-full"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-black mb-6">Resultado Profissional</h2>
                <p class="text-zinc-500 text-lg max-w-2xl mx-auto font-medium">
                    Veja como a nossa IA organiza e estrutura as informações para que você possa focar no desenvolvimento.
                </p>
            </div>
            
            <div class="relative max-w-5xl mx-auto border border-zinc-800 rounded-[40px] overflow-hidden shadow-[0_0_100px_rgba(16,185,129,0.1)] group">
                <img src="/assets/img/app_mockup.png" alt="PRDBOT App Interface" class="w-full h-auto group-hover:scale-[1.02] transition-transform duration-1000">
                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent opacity-40"></div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 md:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20 animate-slide-in">
                <h2 class="text-4xl md:text-5xl font-black mb-6">Poder que Impulsiona seu Projeto</h2>
                <p class="text-zinc-500 text-lg max-w-2xl mx-auto font-medium leading-relaxed">
                    Não gaste dias em documentação. Deixe que nosso "Bot de PRDs" faça o trabalho pesado enquanto você foca no que importa: o produto.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass p-8 rounded-3xl hover:border-emerald-500/30 transition-all group hover:-translate-y-2">
                    <div class="w-16 h-16 rounded-2xl gradient-emerald flex items-center justify-center mb-6 shadow-lg shadow-emerald-500/20 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4 group-hover:text-emerald-400 transition-colors">Markdown Profissional</h3>
                    <p class="text-zinc-500 font-medium leading-relaxed">
                        PRDs estruturados seguindo os melhores padrões de mercado. Pronto para copiar e usar em qualquer ferramenta.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="glass p-8 rounded-3xl hover:border-emerald-500/30 transition-all group hover:-translate-y-2">
                    <div class="w-16 h-16 rounded-2xl bg-zinc-800 flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform group-hover:bg-emerald-900/30">
                        <svg class="w-8 h-8 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4 group-hover:text-emerald-400 transition-colors">Exportação para Word</h3>
                    <p class="text-zinc-500 font-medium leading-relaxed">
                        Baixe seus documentos em formato .docx totalmente editável para compartilhar com sua equipe ou clientes.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="glass p-8 rounded-3xl hover:border-emerald-500/30 transition-all group hover:-translate-y-2">
                    <div class="w-16 h-16 rounded-2xl bg-zinc-800 flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform group-hover:bg-emerald-900/30">
                        <svg class="w-8 h-8 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4 group-hover:text-emerald-400 transition-colors">Vibe Coding Ready</h3>
                    <p class="text-zinc-500 font-medium leading-relaxed">
                        Perfeito para alimentar Cursor ou Windsurf. Obtenha a base técnica necessária para criar seu código com perfeição.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Solutions Section -->
    <section id="solutions" class="py-20 md:py-32 bg-zinc-950/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-20 items-center">
                <div class="order-2 lg:order-1 animate-float">
                    <div class="space-y-6">
                        <div class="glass p-6 rounded-2xl flex items-start space-x-6 border-l-4 border-l-emerald-500">
                             <div class="bg-emerald-500/20 p-3 rounded-lg text-emerald-400">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                             </div>
                             <div>
                                <h4 class="text-lg font-black mb-1">Para o Setor Público</h4>
                                <p class="text-zinc-500 text-sm font-medium">Especifique editais e sistemas governamentais com precisão técnica em minutos.</p>
                             </div>
                        </div>
                        <div class="glass p-6 rounded-2xl flex items-start space-x-6 border-l-4 border-l-blue-500">
                             <div class="bg-blue-500/20 p-3 rounded-lg text-blue-400">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                             </div>
                             <div>
                                <h4 class="text-lg font-black mb-1">Para Fornecedores</h4>
                                <p class="text-zinc-500 text-sm font-medium">Responda propostas técnicas com documentos detalhados que impressionam seus clientes.</p>
                             </div>
                        </div>
                        <div class="glass p-6 rounded-2xl flex items-start space-x-6 border-l-4 border-l-purple-500">
                             <div class="bg-purple-500/20 p-3 rounded-lg text-purple-400">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                             </div>
                             <div>
                                <h4 class="text-lg font-black mb-1">Para Desenvolvedores</h4>
                                <p class="text-zinc-500 text-sm font-medium">Acelere seu fluxo de "Vibe Coding" com instruções claras e documentação pronta para a IA.</p>
                             </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <h2 class="text-4xl md:text-5xl font-black mb-8 leading-tight">Soluções para Todos os <span class="gradient-text gradient-emerald">Cenários</span></h2>
                    <p class="text-zinc-400 text-lg mb-8 font-medium leading-relaxed">
                        Nossa IA foi treinada com milhares de documentos reais para entender as nuances de cada setor, das demandas rígidas do governo às startups mais ágeis.
                    </p>
                    <ul class="space-y-4 mb-10">
                        <li class="flex items-center space-x-3 text-zinc-300">
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                            <span class="font-medium">Redução de 90% no tempo de documentação</span>
                        </li>
                        <li class="flex items-center space-x-3 text-zinc-300">
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                            <span class="font-medium">Maior clareza técnica e menos erros manuais</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-20 md:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20 animate-slide-in">
                <h2 class="text-4xl md:text-5xl font-black mb-6">Planos que cabem no seu bolso</h2>
                <p class="text-zinc-500 text-lg max-w-2xl mx-auto font-medium">
                    Escolha o plano ideal para a sua necessidade e comece a documentar agora.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Plan 1 -->
                <div class="glass p-8 rounded-[40px] border border-zinc-800 flex flex-col hover:border-zinc-700 transition-all">
                    <h3 class="text-xl font-black text-gray-400 mb-2">Individual</h3>
                    <div class="flex items-baseline mb-6">
                        <span class="text-4xl font-black">R$ 10,00</span>
                        <span class="text-zinc-500 ml-2 font-medium">/único</span>
                    </div>
                    <ul class="space-y-4 mb-10 flex-1">
                        <li class="flex items-center space-x-3 text-zinc-300">
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            <span class="font-medium">10 Créditos de PRD</span>
                        </li>
                        <li class="flex items-center space-x-3 text-zinc-300">
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            <span class="font-medium">Exportação DOCX</span>
                        </li>
                        <li class="flex items-center space-x-3 text-zinc-300 opacity-50">
                            <svg class="w-5 h-5 text-zinc-500" fill="currentColor" viewBox="0 0 20 20"><path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg>
                            <span class="font-medium">Suporte Prioritário</span>
                        </li>
                    </ul>
                    <form action="/checkout/create-session" method="POST" class="w-full">
                        <input type="hidden" name="plan" value="individual">
                        <button type="submit" class="w-full py-4 rounded-2xl border border-zinc-700 hover:bg-zinc-800 transition-all font-black text-center">
                            Selecionar
                        </button>
                    </form>
                </div>

                <!-- Plan 2 (Featured) -->
                <div class="relative glass p-8 rounded-[40px] border-2 border-emerald-500/50 flex flex-col transform md:-translate-y-4 shadow-2xl shadow-emerald-500/20">
                    <div class="absolute -top-5 left-1/2 -translate-x-1/2 gradient-emerald text-white px-6 py-1 rounded-full text-xs font-black uppercase tracking-[0.2em] shadow-lg">Mais Popular</div>
                    <h3 class="text-xl font-black text-emerald-400 mb-2">Profissional</h3>
                    <div class="flex items-baseline mb-6">
                        <span class="text-4xl font-black">R$ 24,90</span>
                        <span class="text-zinc-500 ml-2 font-medium">/único</span>
                    </div>
                    <ul class="space-y-4 mb-10 flex-1">
                        <li class="flex items-center space-x-3 text-zinc-300 font-bold">
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            <span>30 Créditos de PRD</span>
                        </li>
                        <li class="flex items-center space-x-3 text-zinc-300">
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            <span class="font-medium">Exportação DOCX</span>
                        </li>
                        <li class="flex items-center space-x-3 text-zinc-300">
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            <span class="font-medium">Suporte Prioritário</span>
                        </li>
                    </ul>
                    <form action="/checkout/create-session" method="POST" class="w-full">
                        <input type="hidden" name="plan" value="professional">
                        <button type="submit" class="w-full py-4 rounded-2xl gradient-emerald text-white font-black text-lg shadow-xl hover:shadow-emerald-500/50 transition-all text-center">
                            Comprar Agora
                        </button>
                    </form>
                </div>

                <!-- Plan 3 -->
                <div class="glass p-8 rounded-[40px] border border-zinc-800 flex flex-col hover:border-zinc-700 transition-all">
                    <h3 class="text-xl font-black text-gray-400 mb-2">Equipe</h3>
                    <div class="flex items-baseline mb-6">
                        <span class="text-4xl font-black">R$ 39,90</span>
                        <span class="text-zinc-500 ml-2 font-medium">/único</span>
                    </div>
                    <ul class="space-y-4 mb-10 flex-1">
                        <li class="flex items-center space-x-3 text-zinc-300 font-bold">
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            <span>50 Créditos de PRD</span>
                        </li>
                        <li class="flex items-center space-x-3 text-zinc-300">
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            <span class="font-medium">Exportação DOCX</span>
                        </li>
                        <li class="flex items-center space-x-3 text-zinc-300">
                            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            <span class="font-medium">Consultoria de Prompt</span>
                        </li>
                    </ul>
                    <form action="/checkout/create-session" method="POST" class="w-full">
                        <input type="hidden" name="plan" value="team">
                        <button type="submit" class="w-full py-4 rounded-2xl border border-zinc-700 hover:bg-zinc-800 transition-all font-black text-center">
                            Selecionar
                        </button>
                    </form>
                </div>
            </div>
            
            <p class="mt-12 text-center text-zinc-500 text-sm italic">
                * Créditos não expiram. Pagamento único, sem assinatura mensal.
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-20 border-t border-zinc-900 bg-zinc-950/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-16 text-center md:text-left">
                <div class="col-span-1 md:col-span-2">
                    <img src="/assets/img/logo.svg" alt="PRDBOT" class="h-10 w-auto mb-6 mx-auto md:mx-0">
                    <p class="text-zinc-500 max-w-sm mx-auto md:mx-0 font-medium">
                        A plataforma definitiva para transformar a "vibe" da sua ideia em documentações técnicas de alto nível.
                    </p>
                </div>
                <div>
                    <h5 class="text-white font-black uppercase tracking-widest text-xs mb-6">Plataforma</h5>
                    <ul class="space-y-4 text-zinc-500 text-sm font-medium">
                        <li><a href="#features" class="hover:text-emerald-400 transition-colors">Recursos</a></li>
                        <li><a href="#solutions" class="hover:text-emerald-400 transition-colors">Soluções</a></li>
                        <li><a href="#pricing" class="hover:text-emerald-400 transition-colors">Preços</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-black uppercase tracking-widest text-xs mb-6">Legal</h5>
                    <ul class="space-y-4 text-zinc-500 text-sm font-medium">
                        <li><a href="#" class="hover:text-emerald-400 transition-colors">Termos</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition-colors">Privacidade</a></li>
                        <li><a href="/login" class="hover:text-emerald-400 transition-colors">Login</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-zinc-900 pt-8 flex flex-col md:flex-row justify-between items-center text-zinc-600 text-xs font-bold uppercase tracking-[0.2em] space-y-4 md:space-y-0 text-center">
                <p>&copy; 2025 PRDBOT - Inteligência Artificial para Produtos.</p>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-emerald-400 transition-colors">Twitter</a>
                    <a href="#" class="hover:text-emerald-400 transition-colors">GitHub</a>
                </div>
            </div>
        </div>
    </footer>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
