#!/bin/bash

echo "🔍 AI PRD Generator - Verificação de Estrutura"
echo "=============================================="
echo ""

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Counters
total=0
passed=0
failed=0

check_file() {
    total=$((total + 1))
    if [ -f "$1" ]; then
        echo -e "${GREEN}✓${NC} $1"
        passed=$((passed + 1))
    else
        echo -e "${RED}✗${NC} $1 ${RED}(FALTANDO)${NC}"
        failed=$((failed + 1))
    fi
}

check_dir() {
    total=$((total + 1))
    if [ -d "$1" ]; then
        echo -e "${GREEN}✓${NC} $1/"
        passed=$((passed + 1))
    else
        echo -e "${RED}✗${NC} $1/ ${RED}(FALTANDO)${NC}"
        failed=$((failed + 1))
    fi
}

echo "📂 Verificando Estrutura de Diretórios..."
echo ""

check_dir "src"
check_dir "src/Config"
check_dir "src/Controllers"
check_dir "src/Models"
check_dir "src/Services"
check_dir "src/Views"
check_dir "src/Views/layouts"
check_dir "src/Views/auth"
check_dir "src/Views/admin"
check_dir "src/Views/user"
check_dir "public"
check_dir "public/css"
check_dir "public/js"
check_dir "database"

echo ""
echo "📄 Verificando Arquivos de Infraestrutura..."
echo ""

check_file "Dockerfile"
check_file "docker-compose.yml"
check_file ".env.example"
check_file ".gitignore"
check_file ".htaccess"
check_file "public/.htaccess"
check_file "README.md"

echo ""
echo "🗄️ Verificando Database..."
echo ""

check_file "database/schema.sql"

echo ""
echo "⚙️ Verificando Configuração..."
echo ""

check_file "src/Config/Database.php"
check_file "src/Config/env.php"

echo ""
echo "🎯 Verificando Router..."
echo ""

check_file "public/index.php"

echo ""
echo "📦 Verificando Models..."
echo ""

check_file "src/Models/User.php"
check_file "src/Models/Settings.php"
check_file "src/Models/Prd.php"

echo ""
echo "🎮 Verificando Controllers..."
echo ""

check_file "src/Controllers/AuthController.php"
check_file "src/Controllers/UserController.php"
check_file "src/Controllers/AdminController.php"
check_file "src/Controllers/AiGeneratorController.php"

echo ""
echo "🔌 Verificando Services..."
echo ""

check_file "src/Services/OpenAIService.php"
check_file "src/Services/GeminiService.php"
check_file "src/Services/N8nService.php"

echo ""
echo "🎨 Verificando Views..."
echo ""

check_file "src/Views/layouts/header.php"
check_file "src/Views/layouts/footer.php"
check_file "src/Views/auth/login.php"
check_file "src/Views/user/dashboard.php"
check_file "src/Views/admin/dashboard.php"
check_file "src/Views/admin/settings.php"
check_file "src/Views/admin/users.php"

echo ""
echo "📁 Verificando Assets..."
echo ""

check_file "public/css/style.css"
check_file "public/js/app.js"

echo ""
echo "=============================================="
echo "📊 RESUMO DA VERIFICAÇÃO"
echo "=============================================="
echo -e "Total de itens verificados: ${YELLOW}$total${NC}"
echo -e "Itens encontrados: ${GREEN}$passed${NC}"
echo -e "Itens faltando: ${RED}$failed${NC}"
echo ""

if [ $failed -eq 0 ]; then
    echo -e "${GREEN}✅ ESTRUTURA COMPLETA!${NC}"
    echo ""
    echo "🚀 Próximos passos:"
    echo "1. Configure o arquivo .env"
    echo "2. Execute o schema.sql no Supabase"
    echo "3. Execute: docker-compose up -d"
    echo "4. Acesse: http://localhost:8080"
    echo ""
    exit 0
else
    echo -e "${RED}❌ ESTRUTURA INCOMPLETA!${NC}"
    echo ""
    echo "Por favor, verifique os arquivos faltando acima."
    echo ""
    exit 1
fi
