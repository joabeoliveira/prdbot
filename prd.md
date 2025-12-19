# PRD: AI PRD Generator MVP (SaaS)

**Versão:** 1.0
**Data:** 18 de Dezembro de 2025
**Status:** Pronto para Desenvolvimento
**Contexto:** Desenvolvimento assistido por IA (Antigravity) para deploy no Easypanel.

---

## 1. Visão Geral do Produto
O **AI PRD Generator** é um SaaS MVP que permite a assinantes criarem Documentos de Requisitos de Produto (PRDs) profissionais e detalhados utilizando Inteligência Artificial (OpenAI ou Gemini). O sistema oferece uma interface moderna, gestão completa via Admin e integração com n8n para automação de notificações.

### 1.1. Objetivos Principais
1.  Permitir que usuários gerem PRDs complexos a partir de uma ideia simples.
2.  Fornecer um painel administrativo para controle total de usuários e configurações de IA (sem mexer em código).
3.  Garantir estabilidade e facilidade de deploy usando PHP Puro e Docker.

---

## 2. Stack Tecnológica
* **Backend:** PHP 8.2+ (Puro/Vanilla) - Estrutura MVC simples sem frameworks pesados.
* **Banco de Dados:** Supabase (PostgreSQL).
* **Frontend:** HTML5, JavaScript (Vanilla), **Tailwind CSS** (via CDN para agilidade).
* **Infraestrutura:** Docker (Containerização para Easypanel).
* **Integrações:**
    * AI: OpenAI API & Google Gemini API.
    * Automação: n8n (Webhooks).
    * PDF: html2pdf.js (Geração no cliente).

---

## 3. Arquitetura de Banco de Dados (Supabase)
O sistema deve utilizar as seguintes tabelas no PostgreSQL. O acesso deve ser via `PDO` no PHP.

### Tabela `users`
| Coluna | Tipo | Descrição |
| :--- | :--- | :--- |
| `id` | UUID | Primary Key (Default: `gen_random_uuid()`) |
| `email` | VARCHAR | Único, email do usuário |
| `password` | VARCHAR | Hash Bcrypt |
| `role` | VARCHAR | 'admin' ou 'subscriber' |
| `credits` | INT | Saldo atual (Default: 10) |
| `subscription_status`| VARCHAR | 'active', 'inactive' |
| `created_at` | TIMESTAMP | Data de cadastro |

### Tabela `settings` (Configuração Dinâmica do Admin)
| Coluna | Tipo | Descrição |
| :--- | :--- | :--- |
| `key` | VARCHAR | Primary Key (ex: `ai_provider`, `openai_key`, `gemini_key`, `system_prompt`) |
| `value` | TEXT | Valor da configuração |

### Tabela `prds`
| Coluna | Tipo | Descrição |
| :--- | :--- | :--- |
| `id` | UUID | Primary Key |
| `user_id` | UUID | Foreign Key (`users.id`) |
| `title` | VARCHAR | Título do PRD |
| `input_text` | TEXT | O que o usuário pediu |
| `output_html` | TEXT | O resultado gerado pela IA |
| `created_at` | TIMESTAMP | Data da geração |

---

## 4. Requisitos Funcionais

### 4.1. Autenticação
* **Login:** Email e Senha. Redirecionamento baseado na role (`admin` -> `/admin`, `subscriber` -> `/dashboard`).
* **Logout:** Encerrar sessão PHP.
* **Segurança:** Proteção contra SQL Injection (Prepared Statements) e XSS.

### 4.2. Área do Assinante (Frontend)
* **Design:** Visual limpo, profissional, uso de sombras suaves e bordas arredondadas (Estilo SaaS Moderno).
* **Dashboard:**
    * Exibir saldo de créditos atual.
    * Histórico de PRDs gerados recentemente.
* **Gerador de PRD:**
    * **Input:** Campo de texto grande ("Descreva sua ideia de produto...").
    * **Ação:** Botão "Gerar PRD" (Bloqueado se `credits <= 0`).
    * **Feedback:** Spinner de carregamento elegante enquanto aguarda a API.
* **Resultado:**
    * Exibição do PRD formatado em HTML (renderizado de Markdown).
    * **Botão Copiar:** Copia o texto para a área de transferência.
    * **Botão Baixar PDF:** Gera um PDF visualmente idêntico à tela usando JS.

### 4.3. Área do Administrador (Backoffice)
* **Gestão de Configuração (Aba Crítica):**
    * **Seletor de IA:** Escolher entre "OpenAI" e "Gemini".
    * **Campos de API Key:** Inputs para salvar as chaves de API no banco (`settings`).
    * **Editor de Prompt:** Textarea para editar o `System Prompt` que instrui a IA.
* **Gestão de Usuários:**
    * Listagem de usuários.
    * Ação: Adicionar/Remover créditos manualmente.
    * Ação: Bloquear acesso.

### 4.4. Motor de IA (Backend Logic)
* O backend deve buscar na tabela `settings` qual provedor usar e qual a API Key.
* **Prompt:** Deve concatenar o `system_prompt` (do banco) com o input do usuário.
* **Consumo:** Deduzir 1 crédito do usuário **apenas** se a chamada da API for bem-sucedida.

### 4.5. Integração com n8n (Webhooks)
O sistema deve ler URLs de webhook do arquivo `.env` e disparar eventos via POST cURL (Non-blocking se possível, ou timeout curto).

* `N8N_WEBHOOK_NEW_USER`: Disparar ao criar conta.
* `N8N_WEBHOOK_GENERATION`: Disparar ao gerar PRD (enviar email e saldo restante).
* `N8N_WEBHOOK_LOW_CREDITS`: Disparar quando créditos chegarem a 0.

---

## 5. Requisitos Não-Funcionais
1.  **Ambiente:** O código deve rodar em container Docker `php:8.2-apache`.
2.  **Variáveis de Ambiente (.env):**
    * `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` (Supabase).
    * `N8N_WEBHOOK_URLS`.
3.  **Performance:** O CSS deve ser minificado ou usado via CDN confiável. As queries ao banco devem ser otimizadas.

---

## 6. Estrutura de Arquivos Sugerida

```text
/var/www/html
├── Dockerfile
├── docker-compose.yml
├── .env
├── src
│   ├── Config
│   │   └── Database.php
│   ├── Controllers
│   │   ├── AuthController.php
│   │   ├── AdminController.php
│   │   └── AiGeneratorController.php
│   ├── Models
│   │   ├── User.php
│   │   └── Settings.php
│   ├── Services
│   │   ├── OpenAIService.php
│   │   ├── GeminiService.php
│   │   └── N8nService.php
│   └── Views
│       ├── layouts
│       │   ├── header.php (Tailwind CDN here)
│       │   └── footer.php
│       ├── auth
│       │   └── login.php
│       ├── admin
│       │   └── dashboard.php
│       └── user
│           └── dashboard.php
└── public
    ├── index.php (Router)
    ├── css
    └── js