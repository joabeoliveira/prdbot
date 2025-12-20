<?php

// Load .env file if exists
$envFile = __DIR__ . '/../../.env';

if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parse key=value
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            $value = trim($value, '"\'');
            
// Set environment variable
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }
    }
}

/**
 * Fallback for production environments (like Vercel)
 * If $_ENV is empty but system envs are set, populate $_ENV
 */
$requiredKeys = [
    'DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_PORT',
    'STRIPE_WEBHOOK_SECRET', 'STRIPE_PLAN_INDIVIDUAL_URL', 
    'STRIPE_PLAN_PROFESSIONAL_URL', 'STRIPE_PLAN_TEAM_URL',
    'APP_ENV', 'APP_DEBUG', 'N8N_WEBHOOK_NEW_USER',
    'N8N_WEBHOOK_GENERATION', 'N8N_WEBHOOK_LOW_CREDITS'
];

foreach ($requiredKeys as $key) {
    if (!isset($_ENV[$key])) {
        $val = getenv($key);
        if ($val !== false) {
            $_ENV[$key] = $val;
        }
    }
}
