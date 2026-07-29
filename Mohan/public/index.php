<?php

/**
 * Front Controller - the single entry point for every request (replacement for @SpringBootApplication).
 */

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('CONFIG_PATH', BASE_PATH . '/config');
define('TEMPLATES_PATH', BASE_PATH . '/templates');

// Autoload: uses Composer if installed, otherwise registers a simple PSR-4-compliant fallback autoloader
if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
} else {
    spl_autoload_register(function (string $class): void {
        $prefix = 'App\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }

        $relativeClass = substr($class, strlen($prefix));
        $file = BASE_PATH . '/src/' . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require $file;
        }
    });
}

require BASE_PATH . '/src/Core/helpers.php';

use App\Controller\AuthController;
use App\Controller\TaskController;
use App\Core\Auth;
use App\Core\Router;

$appConfig = require CONFIG_PATH . '/app.php';

if (!empty($appConfig['timezone'])) {
    date_default_timezone_set($appConfig['timezone']);
}

if (!empty($appConfig['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

set_exception_handler(function (Throwable $e): void {
    log_error($e);
    http_response_code(500);
    echo 'An unexpected error occurred, please try again later.';
});

Auth::start();

$router = new Router();

$router->get('/', [TaskController::class, 'index']);
$router->get('/tasks/create', [TaskController::class, 'create']);
$router->post('/tasks/store', [TaskController::class, 'store']);
$router->get('/tasks/edit', [TaskController::class, 'edit']);
$router->post('/tasks/update', [TaskController::class, 'update']);
$router->get('/tasks/delete', [TaskController::class, 'delete']);
$router->get('/tasks/status', [TaskController::class, 'toggleStatus']);

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
