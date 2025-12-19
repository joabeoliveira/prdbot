<?php

echo "=== Teste de Conexão com Supabase ===\n\n";

// Load environment variables
require_once __DIR__ . '/src/Config/env.php';

echo "1. Verificando variáveis de ambiente...\n";
$host = $_ENV['DB_HOST'] ?? getenv('DB_HOST');
$dbname = $_ENV['DB_NAME'] ?? getenv('DB_NAME');
$user = $_ENV['DB_USER'] ?? getenv('DB_USER');
$pass = $_ENV['DB_PASS'] ?? getenv('DB_PASS');
$port = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?? '5432';

echo "   DB_HOST: {$host}\n";
echo "   DB_NAME: {$dbname}\n";
echo "   DB_USER: {$user}\n";
echo "   DB_PASS: " . (empty($pass) ? 'NÃO DEFINIDA' : '***') . "\n";
echo "   DB_PORT: {$port}\n\n";

// Check if pdo_pgsql extension is loaded
echo "2. Verificando extensão PDO PostgreSQL...\n";
if (!extension_loaded('pdo_pgsql')) {
    echo "   ❌ ERRO: Extensão pdo_pgsql NÃO está instalada!\n";
    echo "   Você precisa habilitar a extensão no php.ini\n";
    echo "   Procure por: extension=pdo_pgsql e remova o ; na frente\n";
    exit(1);
}
echo "   ✅ Extensão pdo_pgsql está instalada\n\n";

// Test DNS resolution
echo "3. Testando resolução DNS...\n";
$ipv4Host = gethostbyname($host);
if ($ipv4Host === $host) {
    echo "   ⚠️  Não conseguiu resolver para IPv4, usando hostname diretamente\n";
} else {
    echo "   ✅ Resolvido para IPv4: {$ipv4Host}\n";
    $host = $ipv4Host;
}
echo "\n";

// Test connection
echo "4. Tentando conectar ao banco de dados...\n";
try {
    $dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
    echo "   DSN: {$dsn}\n";
    
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    
    echo "   ✅ CONEXÃO ESTABELECIDA COM SUCESSO!\n\n";
    
    // Test query
    echo "5. Testando query no banco...\n";
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetch();
    echo "   ✅ PostgreSQL Version: " . $version['version'] . "\n\n";
    
    // Check if users table exists
    echo "6. Verificando tabela 'users'...\n";
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "   ✅ Tabela 'users' existe! Total de usuários: " . $result['count'] . "\n\n";
    
    echo "=== ✅ TODOS OS TESTES PASSARAM! ===\n";
    echo "A conexão com o Supabase está funcionando corretamente.\n";
    
} catch (PDOException $e) {
    echo "   ❌ ERRO DE CONEXÃO!\n";
    echo "   Mensagem: " . $e->getMessage() . "\n\n";
    
    echo "=== Possíveis causas: ===\n";
    echo "1. Credenciais incorretas (usuário/senha)\n";
    echo "2. Host incorreto\n";
    echo "3. Firewall bloqueando a porta 5432\n";
    echo "4. Banco de dados não está acessível externamente\n";
    echo "5. Problema de rede (IPv6 vs IPv4)\n\n";
    
    echo "=== Sugestões: ===\n";
    echo "- Verifique as credenciais no Supabase Dashboard\n";
    echo "- Confirme que o banco permite conexões externas\n";
    echo "- Teste a conexão usando um cliente PostgreSQL (como DBeaver)\n";
    
    exit(1);
}
