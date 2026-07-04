<?php

declare(strict_types=1);

//error_reporting(E_ALL);
//ini_set('display_errors', '1');

use App\Controllers\AuthController;
use App\Controllers\AppointmentController;
use App\Controllers\DashboardController;
use App\Controllers\HealthController;
use App\Controllers\HomeController;
use App\Controllers\PatientController;
use App\Core\Router;
use App\Support\Response;
use Throwable;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$isHttps =
    !empty($_SERVER['HTTPS'])
    && $_SERVER['HTTPS'] !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

if (php_sapi_name() === 'cli-server') {

    $path = parse_url(
        $_SERVER['REQUEST_URI'] ?? '/',
        PHP_URL_PATH
    );

    $file = __DIR__ . $path;

    if ($path !== '/' && is_file($file)) {
        return false;
    }
}

$router = new Router();

$router->get('/', [
    HomeController::class,
    'index'
]);

$router->get('/go-home', [
    HomeController::class,
    'goHome'
]);

$router->get('/health', [
    HealthController::class,
    'index'
]);

$router->get('/appointments', [
    AppointmentController::class,
    'index'
]);

$router->get('/appointments/create', [
    AppointmentController::class,
    'create'
]);

$router->post('/appointments/store', [
    AppointmentController::class,
    'store'
]);

$router->get('/patients', [
    PatientController::class,
    'index'
]);

$router->get(
    '/patients/create',
    [PatientController::class, 'create']
);

$router->get(
    '/patients/edit',
    [PatientController::class, 'edit']
);

$router->post(
    '/patients/update',
    [PatientController::class, 'update']
);

$router->post(
    '/patients/delete',
    [PatientController::class, 'delete']
);

$router->post(
    '/patients/store',
    [PatientController::class, 'store']
);

$router->get('/appointments/edit', [
    AppointmentController::class,
    'edit'
]);

$router->post('/appointments/update', [
    AppointmentController::class,
    'update'
]);

$router->post('/appointments/delete', [
    AppointmentController::class,
    'delete'
]);

$router->get('/login', [
    AuthController::class,
    'login'
]);

$router->post('/login', [
    AuthController::class,
    'handleLogin'
]);

$router->post('/logout', [
    AuthController::class,
    'logout'
]);

$router->get('/dashboard', [
    DashboardController::class,
    'index'
]);

$router->get('/session-demo', [
    DashboardController::class,
    'sessionDemo'
]);

$method =
    $_SERVER['REQUEST_METHOD']
    ?? 'GET';

$path = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

try {

    $router->dispatch(
        $method,
        $path
    );

} catch (Throwable $e) {

    error_log(
        $e->getMessage()
    );

    Response::serverError();
}
/*} catch (Throwable $e) {

    echo '<pre>';
    echo get_class($e) . "\n";
    echo $e->getMessage() . "\n\n";
    echo $e->getFile() . ':' . $e->getLine() . "\n\n";
    echo $e->getTraceAsString();
    echo '</pre>';

    exit;
}*/