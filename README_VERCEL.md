# 🚀 Guia de Deploy no Vercel - PRDBOT

Este guia detalha como hospedar o **PRDBOT** no Vercel usando o runtime de PHP e integrando com Supabase e Stripe.

## 1. Preparação do Repositório
Certifique-se de que os seguintes arquivos estão na raiz do projeto:
- `vercel.json`: Gerencia o roteamento e o runtime.
- `public/index.php`: O ponto de entrada da aplicação.
- `src/Config/env.php`: Atualizado para ler as variáveis do painel do Vercel.

## 2. Configuração no Painel do Vercel

Após importar o projeto do GitHub para o Vercel:

### Passo A: Variáveis de Ambiente
Vá em **Settings > Environment Variables** e adicione as seguintes chaves:

#### 🗄️ Banco de Dados (Supabase)
- `DB_HOST`: db.umqvmqrtdaaaeiormurs.supabase.co
- `DB_NAME`: `postgres`
- `DB_USER`: `postgres`
- `DB_PASS`: Sua senha do banco de dados.
- `DB_PORT`: `5432`

#### 💳 Stripe (Subdomínio Oficial)
- **Endpoint URL**: `https://prd.gptgov.com.br/webhook/stripe`

#### 🤖 Integrações e App
- `STRIPE_WEBHOOK_SECRET`: whsec_...
- `APP_ENV`: `production`
- `APP_DEBUG`: `false`
- `SESSION_LIFETIME`: `7200`

## 3. Configuração do Webhook no Stripe

1. No painel do Stripe, vá em **Developers > Webhooks**.
2. Clique em **Add endpoint**.
3. **Endpoint URL**: `https://seu-projeto.vercel.app/webhook/stripe`
4. **Select events**: Escolha `checkout.session.completed`.
5. Após criar, copie o **Signing secret** e cole na variável `STRIPE_WEBHOOK_SECRET` no painel do Vercel.

## 4. Roteamento e URLs Internas

O arquivo `vercel.json` já está configurado para:
- Redirecionar todas as rotas para o controlador principal.
- Servir arquivos estáticos (CSS, JS, Imagens) corretamente a partir da pasta `public`.

## 5. Limitações Conhecidas no Vercel (PHP)

- **Execution Timeout**: O Vercel tem um limite de tempo para funções serverless (geralmente 10-15s no plano gratuito). Se a geração do PRD via IA demorar mais que isso, a requisição pode falhar. 
- **Solução**: O PRDBOT já utiliza webhooks do n8n e processamento assíncrono para evitar timeouts longos.

---
**PRDBOT** - Sistema de Geração de PRDs com IA.
