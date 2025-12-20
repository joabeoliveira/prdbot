<?php

// Configure session for Vercel (read-only filesystem and HTTPS)
if (isset($_SERVER['VERCEL']) || (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')) {
    if (isset($_SERVER['VERCEL'])) {
        session_save_path('/tmp');
    }
    ini_set('session.cookie_secure', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
}

// Start session
session_start();

// Load environment variables
require_once __DIR__ . '/../src/Config/env.php';

// Debug mode enabled for PRD generation diagnostics
error_reporting(E_ALL);
ini_set('display_errors', '1');
// log_errors is also good for Vercel logs
ini_set('log_errors', '1');

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Simple Router
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remove query string
$uri = strtok($requestUri, '?');

// Remove trailing slash
$uri = rtrim($uri, '/');

// Default route
if ($uri === '' || $uri === '/') {
    require __DIR__ . '/../src/Views/landing.php';
    exit;
}

// Route handling
try {
    switch ($uri) {
        // Auth routes
        case '/login':
            if ($requestMethod === 'GET') {
                require __DIR__ . '/../src/Views/auth/login.php';
            } elseif ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AuthController();
                $controller->login();
            }
            break;

        case '/register':
            if ($requestMethod === 'GET') {
                require __DIR__ . '/../src/Views/auth/register.php';
            } elseif ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AuthController();
                $controller->register();
            }
            break;

        case '/logout':
            $controller = new \App\Controllers\AuthController();
            $controller->logout();
            break;

        case '/auth/set-initial-password':
            if ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AuthController();
                $controller->setInitialPassword();
            }
            break;

        case '/forgot-password':
            require __DIR__ . '/../src/Views/auth/forgot_password.php';
            break;

        // User dashboard
        case '/dashboard':
            $controller = new \App\Controllers\UserController();
            $controller->dashboard();
            break;

        case '/generate-prd':
            if ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AiGeneratorController();
                $controller->generate();
            }
            break;

        case '/feedback':
            if ($requestMethod === 'POST') {
                $controller = new \App\Controllers\CustomerCareController();
                $controller->submitFeedback();
            }
            break;

        case '/api/tutorial-url':
            $controller = new \App\Controllers\CustomerCareController();
            $controller->getTutorialUrl();
            break;

        // Admin routes
        case '/admin':
        case '/admin/dashboard':
            $controller = new \App\Controllers\AdminController();
            $controller->dashboard();
            break;

        case '/admin/settings':
            if ($requestMethod === 'GET') {
                $controller = new \App\Controllers\AdminController();
                $controller->settings();
            } elseif ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AdminController();
                $controller->updateSettings();
            }
            break;

        case '/admin/users':
            $controller = new \App\Controllers\AdminController();
            $controller->users();
            break;

        case '/admin/add-credits':
            if ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AdminController();
                $controller->addCredits();
            }
            break;

        case '/admin/set-credits':
            if ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AdminController();
                $controller->setCredits();
            }
            break;

        case '/admin/update-user-status':
            if ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AdminController();
                $controller->updateUserStatus();
            }
            break;

        case '/admin/store-user':
            if ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AdminController();
                $controller->storeUser();
            }
            break;

        case '/admin/update-user':
            if ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AdminController();
                $controller->updateUser();
            }
            break;

        case '/admin/delete-user':
            if ($requestMethod === 'POST') {
                $controller = new \App\Controllers\AdminController();
                $controller->deleteUser();
            }
            break;

        // Checkout routes
        case '/webhook/stripe':
            $controller = new \App\Controllers\StripeWebhookController();
            $controller->handle();
            break;

        case '/checkout':
            $controller = new \App\Controllers\CheckoutController();
            $controller->index();
            break;

        case '/checkout/create-session':
            if ($requestMethod === 'POST') {
                $controller = new \App\Controllers\CheckoutController();
                $controller->createSession();
            }
            break;

        case '/checkout/success':
            $controller = new \App\Controllers\CheckoutController();
            $controller->success();
            break;

        // 404
        default:
            http_response_code(404);
            echo "404 - Page Not Found";
            break;
    }
} catch (\Exception $e) {
    error_log("Application Error: " . $e->getMessage());
    http_response_code(500);
    echo "An error occurred. Please try again later.";
}
