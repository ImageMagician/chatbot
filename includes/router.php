<?php

use App\Controllers\CategoriesController;
use App\Controllers\HomeController;
use App\Controllers\AdminController;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestOnlyMiddleware;
use App\Controllers\ApiController;
use App\Controllers\MessagesController;
use App\Controllers\ProductsController;

// .htaccess to convert param-based uri to slash-based uri
$request = trim( $_GET['url'] ?? '', '/');
$method  = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Set Routes
$getRoutes = [
    '' =>                               [HomeController::class, 'index'],
    'admin/login' =>                    [AdminController::class, 'login', [GuestOnlyMiddleware::class]],
    'admin/verify' =>                   [AdminController::class, 'verify', [GuestOnlyMiddleware::class]],
    'admin/forgot' =>                   [AdminController::class, 'forgot', [GuestOnlyMiddleware::class]],
    'admin/reset' =>                    [AdminController::class, 'resetPasswordForm', [GuestOnlyMiddleware::class]],

    'admin' =>                          [AdminController::class, 'index', [AuthMiddleware::class]],

    'admin/products' =>                 [ProductsController::class, 'index', [AuthMiddleware::class]],
    'admin/products/{id}' =>            [ProductsController::class, 'showSingleProduct', [AuthMiddleware::class]],

    'admin/categories' =>               [CategoriesController::class, 'index', [AuthMiddleware::class]],
    'admin/categories/{id}' =>          [CategoriesController::class, 'showSingleCategory', [AuthMiddleware::class]],
];

$postRoutes = [
    // Proxy file for ChatGPT processing
    'api/proxy' =>                      [ApiController::class, 'proxy'],

    'admin/signin' =>                   [AdminController::class, 'userLogin'],
    'admin/logout' =>                   [AdminController::class, 'userLogout'],
    'admin/forgot/process' =>           [AdminController::class, 'passwordResetEmail', [GuestOnlyMiddleware::class]],
    'admin/reset/process' =>            [AdminController::class, 'passwordResetProcess', [GuestOnlyMiddleware::class]],

    'admin/system_message/new' =>       [MessagesController::class, 'newSystemMessage', [AuthMiddleware::class]],
    'admin/system_message/edit' =>      [MessagesController::class, 'editSystemMessage', [AuthMiddleware::class]],
    'admin/system_message/delete' =>    [MessagesController::class, 'deleteSystemMessage', [AuthMiddleware::class]],

    // Products
    'admin/products/new' =>             [MessagesController::class, 'addProduct', [AuthMiddleware::class]],
    'admin/products/update/{id}' =>     [ProductsController::class, 'editProduct', [AuthMiddleware::class]],
    'admin/products/delete' =>          [MessagesController::class, 'deleteProduct', [AuthMiddleware::class]],

    // Specifications
    'admin/spec/new' =>                 [ProductsController::class, 'addProductSpec', [AuthMiddleware::class]],
    'admin/spec/update/{id}' =>         [ProductsController::class, 'editProductSpec', [AuthMiddleware::class]],
    'admin/spec/delete/{id}' =>         [ProductsController::class, 'deleteProductSpec', [AuthMiddleware::class]],

    // Categories
    'admin/categories/new' =>           [CategoriesController::class, 'store', [AuthMiddleware::class]],
    'admin/categories/edit/{id}' =>     [CategoriesController::class, 'edit', [AuthMiddleware::class]],
    'admin/categories/update/{id}' =>   [CategoriesController::class, 'update', [AuthMiddleware::class]],
    'admin/categories/delete/{id}' =>   [CategoriesController::class, 'delete', [AuthMiddleware::class]],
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