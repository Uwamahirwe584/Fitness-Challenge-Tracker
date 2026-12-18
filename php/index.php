<?php

declare(strict_types=1);

require __DIR__ . '/config/env.php';
$appConfig = require __DIR__ . '/config/app.php';

date_default_timezone_set($appConfig['timezone']);
ini_set('display_errors', $appConfig['debug'] ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.cookie_secure', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? '1' : '0');
session_start();

spl_autoload_register(function (string $class): void {
    $folders = [
        __DIR__ . '/app/Core/',
        __DIR__ . '/app/Controllers/',
        __DIR__ . '/app/Models/',
        __DIR__ . '/app/Services/',
    ];
    foreach ($folders as $folder) {
        $file = $folder . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

$db = Database::connection();
$route = $_GET['route'] ?? 'home';

try {
    switch ($route) {
        case 'login':
            (new AuthController($db))->login();
            break;
        case 'register':
            (new AuthController($db))->register();
            break;
        case 'logout':
            (new AuthController($db))->logout();
            break;
        case 'dashboard':
            (new DashboardController($db))->home();
            break;
        case 'goal':
            (new DashboardController($db))->goal();
            break;
        case 'activity':
            (new DashboardController($db))->activity();
            break;
        case 'nutrition':
            (new DashboardController($db))->nutrition();
            break;
        case 'profile':
            (new DashboardController($db))->profile();
            break;
        case 'settings':
            (new DashboardController($db))->settings();
            break;
        case 'reports':
            (new DashboardController($db))->reports();
            break;
        case 'api/activities':
        case 'api/goals':
        case 'api/nutrition':
            (new ApiController($db))->resource(substr($route, 4));
            break;
        case 'api/auth/login':
            (new ApiAuthController($db))->login();
            break;
        case 'api/auth/register':
            (new ApiAuthController($db))->register();
            break;
        case 'api/health':
            (new ApiHealthController($db))->health();
            break;
        case 'api/users/me':
            (new ApiAuthController($db))->me();
            break;
        case 'api/users':
            (new ApiController($db))->resource('users');
            break;
        case 'admin':
            (new AdminController($db))->index();
            break;
        case 'manager':
            (new AdminController($db))->manager();
            break;
        case 'home':
        default:
            require __DIR__ . '/app/Views/home.php';
            break;
    }
} catch (Throwable $e) {
    if (str_starts_with($route, 'api/')) {
        error_log($e->__toString());
        ApiResponse::error(new ApiException(
            500,
            'internal_error',
            'The request could not be completed.'
        ));
    } else {
        error_log($e->__toString());
        http_response_code(500);
        echo '<h1>Application error</h1>';
        if ($appConfig['debug']) {
            echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
        }
    }
}
