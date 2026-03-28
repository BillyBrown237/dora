<?php

declare(strict_types=1);

define('BASE_PATH', __DIR__);
define('BASE_URL',  rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'));

session_start();

spl_autoload_register(static function (string $class): void {
    $file = BASE_PATH . '/' . str_replace(['App\\', '\\'], ['app/', '/'], $class) . '.php';
    if (file_exists($file)) require_once $file;
});

use App\Core\Router;
use App\Middleware\Auth;
use App\Controllers\{
    AuthController, DashboardController, EmployeeController,
    DepartmentController, AttendanceController, LeaveController,
    ReportController, KioskController
};

$router = new Router();

// Public
$router->get('/login',  [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/kiosk',  [KioskController::class, 'index']);
$router->post('/kiosk', [KioskController::class, 'checkin']);

$login = fn() => Auth::requireLogin();
$hr    = fn() => Auth::requireHR();
$admin = fn() => Auth::requireAdmin();

// Any logged-in user
$router->get('/',          [DashboardController::class, 'index'], $login);
$router->get('/dashboard', [DashboardController::class, 'index'], $login);
$router->get('/leaves',    [LeaveController::class,     'index'], $login);
$router->post('/leaves',   [LeaveController::class,     'store'], $login);
$router->post('/leaves/{id}/delete', [LeaveController::class, 'destroy'], $login);

// HR + Admin
$router->get('/employees',                [EmployeeController::class,   'index'],   $hr);
$router->post('/employees',               [EmployeeController::class,   'store'],   $hr);
$router->post('/employees/{id}/update',   [EmployeeController::class,   'update'],  $hr);
$router->post('/employees/{id}/delete',   [EmployeeController::class,   'destroy'], $hr);
$router->post('/employees/{id}/pin',      [EmployeeController::class,   'setPin'],  $hr);

$router->get('/departments',              [DepartmentController::class, 'index'],   $hr);
$router->post('/departments',             [DepartmentController::class, 'store'],   $hr);
$router->post('/departments/{id}/update', [DepartmentController::class, 'update'],  $hr);
$router->post('/departments/{id}/delete', [DepartmentController::class, 'destroy'], $hr);

$router->get('/attendance',               [AttendanceController::class, 'index'],   $hr);
$router->post('/attendance',              [AttendanceController::class, 'store'],   $hr);
$router->post('/attendance/{id}/update',  [AttendanceController::class, 'update'],  $hr);
$router->post('/attendance/{id}/delete',  [AttendanceController::class, 'destroy'], $hr);

$router->post('/leaves/{id}/approve',     [LeaveController::class, 'approve'], $hr);
$router->post('/leaves/{id}/deny',        [LeaveController::class, 'deny'],    $hr);

$router->get('/reports',      [ReportController::class, 'index'], $hr);
$router->get('/reports/data', [ReportController::class, 'data'],  $hr);

// Admin only
$router->post('/employees/{id}/access', [EmployeeController::class, 'setAccess'], $admin);

// Dispatch
$uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
if (BASE_URL !== '' && str_starts_with($uri, BASE_URL)) {
    $uri = substr($uri, strlen(BASE_URL)) ?: '/';
}
$uri = '/' . ltrim($uri, '/');

$router->dispatch($_SERVER['REQUEST_METHOD'], $uri);
