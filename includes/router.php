<?php

use App\Controllers\HomeController;
use App\Controllers\AdminController;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestOnlyMiddleware;
use App\Controllers\ApiController;
use App\Controllers\MessagesController;
use App\Controllers\ProductsController;

// .htaccess to convert param-based uri to slash-based uri
$request = trim( $_GET['url'] ?? '', '/');
error_log("Request: " . $request);
echo "routing request: " . $request;
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Set Routes
$getRoutes = [
    '' => [HomeController::class, 'index'],
    'admin' => [AdminController::class, 'index', [AuthMiddleware::class]],
    'admin/login' => [AdminController::class, 'login', [GuestOnlyMiddleware::class]],
    'admin/verify' => [AdminController::class, 'verify', [GuestOnlyMiddleware::class]],
    'admin/forgot' => [AdminController::class, 'forgot', [GuestOnlyMiddleware::class]],
    'admin/reset' => [AdminController::class, 'resetPasswordForm', [GuestOnlyMiddleware::class]],
    'admin/product/{id}' => [ProductsController::class, 'show', [AuthMiddleware::class]],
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
    'admin/spec/update/{id}' => [ProductsController::class, 'editProductSpec', [AuthMiddleware::class]],
];

$routes = ($method === "POST") ? $postRoutes : $getRoutes;

$matched = false;

foreach ($routes as $route => $handler) {
    $pattern = preg_replace('/\{([a-zA-z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $route);
    $pattern = "@^" . $pattern . "$@";

    if (preg_match($pattern, $request, $matches)) {
        array_shift($matches);
        [$controllerClass, $method, $middlewares] = array_pad($handler, 3, []);

        // Run middleware checks
        foreach ((array)$middlewares as $middlewareClass) {
            $middleware = new $middlewareClass();
            if (!$middleware->handle()) {
                return; // Stop if middleware fails
            }
        }

        $controller = new $controllerClass();
        $controller->$method(...$matches);
        $matched = true;
        break;
    }
}

if (!$matched) {
    http_response_code(404);
    echo "Index: 404 Not Found";
}