<?php
// Autoloader đơn giản cho thư mục api
spl_autoload_register(function ($class) {
    // Project-specific namespace prefix
    $prefix = 'App\\Api\\';

    // Base directory for the namespace prefix
    $base_dir = __DIR__ . '/';

    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return; // no, move to the next registered autoloader
    }

    // Get the relative class name
    $relative_class = substr($class, $len);

    // Replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators in the relative class name, append
    // with .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

// Require JwtAuth.php explicitly because autoloader only loads classes, not standalone functions
require_once __DIR__ . '/core/JwtAuth.php';

use App\Api\Core\Router;
use function App\Api\Core\auth;

$router = new Router();

$cAuth = 'App\Api\Controllers\AuthApiController';
$cCat  = 'App\Api\Controllers\CategoryApiController';
$cProd = 'App\Api\Controllers\ProductApiController';
$cCart = 'App\Api\Controllers\CartApiController';
$cOrd  = 'App\Api\Controllers\OrderApiController';
$cPay  = 'App\Api\Controllers\PaymentApiController';

// --- Auth Endpoints ---
$router->add('POST', '/api/auth/register', [$cAuth, 'register']);
$router->add('POST', '/api/auth/login', [$cAuth, 'login']);
$router->add('POST', '/api/auth/forgot-password', [$cAuth, 'forgotPassword']);
$router->add('GET', '/api/auth/profile', [$cAuth, 'profile'], [auth()]);
$router->add('PUT', '/api/auth/profile', [$cAuth, 'updateProfile'], [auth()]);
$router->add('POST', '/api/auth/change-password', [$cAuth, 'changePassword'], [auth()]);

// --- Categories ---
$router->add('GET', '/api/categories', [$cCat, 'index']);
$router->add('GET', '/api/categories/:id', [$cCat, 'show']);
$router->add('POST', '/api/categories', [$cCat, 'create'], [auth('Admin')]);
$router->add('PUT', '/api/categories/:id', [$cCat, 'update'], [auth('Admin')]);
$router->add('DELETE', '/api/categories/:id', [$cCat, 'delete'], [auth('Admin')]);

// --- Products ---
$router->add('GET', '/api/products', [$cProd, 'index']);
$router->add('POST', '/api/products', [$cProd, 'create'], [auth('Admin')]);
$router->add('PUT', '/api/products/:id', [$cProd, 'update'], [auth('Admin')]);
$router->add('DELETE', '/api/products/:id', [$cProd, 'delete'], [auth('Admin')]);

// --- Cart ---
$router->add('GET', '/api/cart', [$cCart, 'index'], [auth('User')]);
$router->add('POST', '/api/cart', [$cCart, 'add'], [auth('User')]);
$router->add('PUT', '/api/cart/:id', [$cCart, 'update'], [auth('User')]);
$router->add('DELETE', '/api/cart/:id', [$cCart, 'delete'], [auth('User')]);
$router->add('DELETE', '/api/cart', [$cCart, 'clear'], [auth('User')]);

// --- Orders ---
$router->add('POST', '/api/orders', [$cOrd, 'create'], [auth('User')]);
$router->add('GET', '/api/orders', [$cOrd, 'index'], [auth()]);
$router->add('GET', '/api/orders/:id', [$cOrd, 'show'], [auth()]);
$router->add('PUT', '/api/orders/:id/cancel', [$cOrd, 'cancel'], [auth()]);
$router->add('PUT', '/api/orders/:id/status', [$cOrd, 'updateStatus'], [auth('Admin')]);

// --- Payment ---
$router->add('POST', '/api/payment', [$cPay, 'process'], [auth('User')]);

// Health check endpoint
$router->add('GET', '/api/health', function() {
    header('Content-Type: application/json');
    http_response_code(200);
    echo json_encode(["status" => "ok"]);
});

// --- Dispatch ---
// Because we placed the API in the "api" directory, requests might come in as "/api/..." 
// The router is configured to match the full path starting with /api
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
