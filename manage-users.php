<?php

echo "=== Gerenciador de Usuários - Supabase ===\n\n";

// Load environment variables
require_once __DIR__ . '/src/Config/env.php';
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

try {
    $db = Database::getConnection();
    echo "✅ Conectado ao Supabase!\n\n";
    
    // Check if admin user exists
    echo "1. Verificando usuário admin...\n";
    $stmt = $db->prepare("SELECT id, email, role, credits, subscription_status FROM users WHERE email = :email");
    $stmt->execute(['email' => 'admin@prdbot.com']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "   ℹ️  Usuário admin JÁ EXISTE:\n";
        echo "      Email: {$admin['email']}\n";
        echo "      Role: {$admin['role']}\n";
        echo "      Credits: {$admin['credits']}\n";
        echo "      Status: {$admin['subscription_status']}\n\n";
        
        echo "2. Atualizando senha do admin para 'admin123'...\n";
        $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $db->prepare("UPDATE users SET password = :password WHERE email = :email");
        $stmt->execute([
            'password' => $hashedPassword,
            'email' => 'admin@prdbot.com'
        ]);
        echo "   ✅ Senha atualizada com sucesso!\n\n";
        
    } else {
        echo "   ⚠️  Usuário admin NÃO EXISTE\n\n";
        
        echo "2. Criando usuário admin...\n";
        $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
        
        $stmt = $db->prepare("
            INSERT INTO users (email, password, role, credits, subscription_status)
            VALUES (:email, :password, 'admin', 999999, 'active')
            RETURNING id
        ");
        
        $stmt->execute([
            'email' => 'admin@prdbot.com',
            'password' => $hashedPassword
        ]);
        
        $result = $stmt->fetch();
        echo "   ✅ Usuário admin criado com sucesso! ID: {$result['id']}\n\n";
    }
    
    // List all users
    echo "3. Listando todos os usuários:\n";
    $stmt = $db->query("SELECT id, email, role, credits, subscription_status, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
    
    if (empty($users)) {
        echo "   ⚠️  Nenhum usuário encontrado\n";
    } else {
        echo "   Total: " . count($users) . " usuário(s)\n\n";
        foreach ($users as $user) {
            echo "   - Email: {$user['email']}\n";
            echo "     Role: {$user['role']}\n";
            echo "     Credits: {$user['credits']}\n";
            echo "     Status: {$user['subscription_status']}\n";
            echo "     Criado em: {$user['created_at']}\n";
            echo "     ---\n";
        }
    }
    
    echo "\n=== ✅ CONCLUÍDO! ===\n";
    echo "Agora você pode fazer login com:\n";
    echo "Email: admin@prdbot.com\n";
    echo "Senha: admin123\n";
    
} catch (Exception $e) {
    echo "❌ ERRO: " . $e->getMessage() . "\n";
    exit(1);
}
