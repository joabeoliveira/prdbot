# 🚀 Quick Start Guide - AI PRD Generator

## ⚡ Início Rápido (5 minutos)

### 1️⃣ Configurar Supabase

```bash
# 1. Acesse https://supabase.com e crie um projeto
# 2. Vá em SQL Editor
# 3. Cole e execute o conteúdo de: database/schema.sql
# 4. Copie as credenciais de conexão (Settings > Database)
```

### 2️⃣ Configurar Ambiente

```bash
# Copie o arquivo de exemplo
cp .env.example .env

# Edite .env e adicione suas credenciais Supabase
nano .env
```

**Exemplo de .env:**
```env
DB_HOST=db.xxxxxxxxxxxxx.supabase.co
DB_NAME=postgres
DB_USER=postgres
DB_PASS=sua-senha-aqui
DB_PORT=5432
```

### 3️⃣ Executar com Docker

```bash
# Build e start
docker-compose up -d

# Ver logs
docker-compose logs -f

# Parar
docker-compose down
```

### 4️⃣ Acessar a Aplicação

```
URL: http://localhost:8080

Credenciais padrão:
Email: admin@prdbot.com
Senha: admin123

⚠️ ALTERE A SENHA APÓS PRIMEIRO LOGIN!
```

### 5️⃣ Configurar IA

1. Login como admin
2. Vá em **Configurações**
3. Escolha o provedor (OpenAI ou Gemini)
4. Adicione sua API Key:
   - **OpenAI**: https://platform.openai.com/api-keys
   - **Gemini**: https://makersuite.google.com/app/apikey
5. Salve

### 6️⃣ Testar Geração de PRD

1. Vá em **Dashboard**
2. Digite uma ideia de produto
3. Clique em **Gerar PRD com IA**
4. Aguarde a geração
5. Copie ou baixe o PDF

---

## 🐳 Deploy no Easypanel

### Via Git

```bash
# 1. Push para GitHub/GitLab
git init
git add .
git commit -m "Initial commit"
git remote add origin <seu-repo>
git push -u origin main

# 2. No Easypanel:
# - Create New App
# - Connect Git Repository
# - Add Environment Variables (do .env)
# - Deploy!
```

### Variáveis de Ambiente no Easypanel

```
DB_HOST=<supabase-host>
DB_NAME=postgres
DB_USER=postgres
DB_PASS=<supabase-password>
DB_PORT=5432
N8N_WEBHOOK_NEW_USER=<opcional>
N8N_WEBHOOK_GENERATION=<opcional>
N8N_WEBHOOK_LOW_CREDITS=<opcional>
```

---

## 🔧 Comandos Úteis

### Docker

```bash
# Ver status
docker-compose ps

# Reiniciar
docker-compose restart

# Ver logs em tempo real
docker-compose logs -f web

# Rebuild após mudanças
docker-compose up -d --build

# Limpar tudo
docker-compose down -v
```

### Verificar Estrutura

```bash
# Executar script de verificação
bash verify-structure.sh
```

---

## 📝 Checklist de Deploy

- [ ] Supabase configurado
- [ ] Schema SQL executado
- [ ] Arquivo .env criado
- [ ] Credenciais do banco corretas
- [ ] Docker rodando
- [ ] Aplicação acessível
- [ ] Login funcionando
- [ ] API Key configurada
- [ ] Geração de PRD testada
- [ ] Senha admin alterada

---

## 🆘 Troubleshooting

### Erro de Conexão com Banco

```bash
# Verifique as credenciais no .env
cat .env

# Teste a conexão manualmente
psql -h <DB_HOST> -U <DB_USER> -d <DB_NAME>
```

### Erro 500 na Aplicação

```bash
# Veja os logs
docker-compose logs -f web

# Verifique se o schema foi executado
# Verifique se as extensões PHP estão instaladas
```

### PRD não gera

- [ ] Verifique se a API Key está correta
- [ ] Verifique se o usuário tem créditos
- [ ] Veja os logs do Docker
- [ ] Teste a API Key diretamente

### Docker não inicia

```bash
# Verifique se a porta 8080 está livre
netstat -an | grep 8080

# Mude a porta no docker-compose.yml se necessário
ports:
  - "8081:80"  # Mude para 8081
```

---

## 📚 Recursos

- **Documentação Completa**: `README.md`
- **Guia de Deploy**: `DEPLOYMENT_GUIDE.md`
- **Status do Projeto**: `PROJECT_STATUS.md`
- **Schema SQL**: `database/schema.sql`

---

## 🎯 Próximos Passos

1. ✅ Configure o Supabase
2. ✅ Execute localmente
3. ✅ Teste todas as funcionalidades
4. ✅ Configure API Key
5. ✅ Altere senha admin
6. ✅ Deploy no Easypanel
7. 🎉 Compartilhe com usuários!

---

## 💡 Dicas

- Use **OpenAI GPT-4o-mini** para custo-benefício
- Configure **n8n** para notificações automáticas
- Monitore o uso de créditos dos usuários
- Faça backup regular do banco Supabase
- Customize o system prompt para melhores resultados

---

**Pronto para começar? Execute:**

```bash
bash verify-structure.sh && docker-compose up -d
```

🚀 **Boa sorte com seu MVP!**
