<?php

use App\Controllers\HomeController;
use App\Controllers\AdminController;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestOnlyMiddleware;
use App\Controllers\ApiController;
use App\Controllers\MessagesController;

// .htaccess to convert param-based uri to slash based uri
$request = trim( $_GET['url'] ?? '', '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Set Routes
$getRoutes = [
    '' => [HomeController::class, 'index'],
    'admin' => [AdminController::class, 'index', [AuthMiddleware::class]],
    'admin/login' => [AdminController::class, 'login', [GuestOnlyMiddleware::class]],
    'admin/verify' => [AdminController::class, 'verify', [GuestOnlyMiddleware::class]],
    'admin/forgot' => [AdminController::class, 'forgot', [GuestOnlyMiddleware::class]],
    'admin/reset' => [AdminController::class, 'resetPasswordForm', [GuestOnlyMiddleware::class]],
];

$postRoutes = [
    'admin/signin' => [AdminController::class, 'userLogin'],
    'admin/logout' => [AdminController::class, 'userLogout'],
    'admin/forgot/process' => [AdminController::class, 'passwordResetEmail', [GuestOnlyMiddleware::class]],
    'admin/reset/process' => [AdminController::class, 'passwordResetProcess', [GuestOnlyMiddleware::class]],
    'api/proxy' => [ApiController::class, 'proxy'],
    'admin/system_message/new' => [MessagesController::class, 'newSystemMessage', [AuthMiddleware::class]],
    'admin/system_message/edit' => [MessagesController::class, 'editSystemMessage', [AuthMiddleware::class]],
    'admin/system_message/delete' => [MessagesController::class, 'deleteSystemMessage', [AuthMiddleware::class]],
    'admin/category/new' => [MessagesController::class, 'newCategory', [AuthMiddleware::class]],
    'admin/category/edit' => [MessagesController::class, 'editCategory', [AuthMiddleware::class]],
    'admin/category/delete' => [MessagesController::class, 'deleteCategory', [AuthMiddleware::class]],
    'admin/product/new' => [MessagesController::class, 'addProduct', [AuthMiddleware::class]],
    'admin/product/edit' => [MessagesController::class, 'editProduct', [AuthMiddleware::class]],
    'admin/product/delete' => [MessagesController::class, 'deleteProduct', [AuthMiddleware::class]],
];

$routes = ($method === "POST") ? $postRoutes : $getRoutes;

if (array_key_exists($request, $routes)) {
    [$controllerClass, $method, $middlewares] = array_pad($routes[$request], 3, []);

    // Run middleware checks
    foreach($middlewares as $middlewareClass) {
        $middleware = new $middlewareClass();
        if (!$middleware->handle()) {
            return; // Stop if middleware fails
        }
    }

    $controller = new $controllerClass();
    $controller->$method();
} else {
    http_response_code(404);
    echo "404 Not Found";
}