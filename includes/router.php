<?php

use App\Middleware\AuthMiddleware;
use App\Middleware\GuestOnlyMiddleware;

use App\Controllers\CategoriesController;
use App\Controllers\DiscontinuedController;
use App\Controllers\HomeController;
use App\Controllers\AdminController;
use App\Controllers\ApiController;
use App\Controllers\MessagesController;
use App\Controllers\ProductsController;
use App\Controllers\SystemPromptsController;
use App\Controllers\QuestionThreadsController;
use App\Controllers\DocumentsController;

// .htaccess to convert param-based uri to slash-based uri
$request = trim( $_GET['url'] ?? '', '/');
$method  = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Handle preflight OPTIONS requests globally
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");
    header("Access-Control-Max-Age: 86400"); // optional: cache for 24 hours
    http_response_code(200);
    exit;
}

// Set Routes
$getRoutes = [
    ''                              =>  [HomeController::class, 'index'],
    'admin/login'                   =>  [AdminController::class, 'login', [GuestOnlyMiddleware::class]],
    'admin/verify'                  =>  [AdminController::class, 'verify', [GuestOnlyMiddleware::class]],
    'admin/forgot'                  =>  [AdminController::class, 'forgot', [GuestOnlyMiddleware::class]],
    'admin/reset'                   =>  [AdminController::class, 'resetPasswordForm', [GuestOnlyMiddleware::class]],

    'admin'                         =>  [AdminController::class, 'index', [AuthMiddleware::class]],
    'admin/users'                   =>  [AdminController::class, 'users', [AuthMiddleware::class]],

    'admin/products'                =>  [ProductsController::class, 'index', [AuthMiddleware::class]],
    'admin/products/{id}'           =>  [ProductsController::class, 'showSingleProduct', [AuthMiddleware::class]],

    'admin/categories'              =>  [CategoriesController::class, 'index', [AuthMiddleware::class]],

    'admin/discontinued'            =>  [DiscontinuedController::class, 'index', [AuthMiddleware::class]],

    'admin/threads'                 =>  [QuestionThreadsController::class, 'index', [AuthMiddleware::class]],

    'api/fetch-categories'          =>  [CategoriesController::class, 'fetchCategories', [AuthMiddleware::class]],
    'admin/documents'               =>  [DocumentsController::class, 'index', [AuthMiddleware::class]],
];

$postRoutes = [
    // Proxy file for ChatGPT processing
    'api/proxy'                         => [ApiController::class, 'proxy'],
    'api/remote'                        =>  [ApiController::class, 'proxy'],
    'api/products'                      =>  [ApiController::class, 'remoteGetAllProducts'],

    'admin/signin'                      => [AdminController::class, 'userLogin'],
    'admin/logout'                      => [AdminController::class, 'userLogout'],
    'admin/forgot/process'              => [AdminController::class, 'passwordResetEmail', [GuestOnlyMiddleware::class]],
    'admin/reset/process'               => [AdminController::class, 'passwordResetProcess', [GuestOnlyMiddleware::class]],

    'admin/system_message/new'          => [MessagesController::class, 'newSystemMessage', [AuthMiddleware::class]],
    'admin/system_message/edit'         => [MessagesController::class, 'editSystemMessage', [AuthMiddleware::class]],
    'admin/system_message/delete'       => [MessagesController::class, 'deleteSystemMessage', [AuthMiddleware::class]],

    'admin/general_messages/new'         => [SystemPromptsController::class, 'store', [AuthMiddleware::class]],
    'admin/general_messages/update/{id}' => [SystemPromptsController::class, 'edit', [AuthMiddleware::class]],
    'admin/general_messages/delete/{id}' => [SystemPromptsController::class, 'delete', [AuthMiddleware::class]],

    // Users
    'admin/users/new'                   => [AdminController::class, 'addNewUser', [AuthMiddleware::class]],
    'admin/users/delete'                => [AdminController::class, 'deleteUser', [AuthMiddleware::class]],

    // Products
    'admin/products/new'                => [ProductsController::class, 'store', [AuthMiddleware::class]],
    'admin/products/update/{id}'        => [ProductsController::class, 'edit', [AuthMiddleware::class]],
    'admin/products/delete/{id}'        => [ProductsController::class, 'delete', [AuthMiddleware::class]],

    // Specifications
    'admin/specifications/new'          => [ProductsController::class, 'addProductSpec', [AuthMiddleware::class]],
    'admin/specifications/update/{id}'  => [ProductsController::class, 'editProductSpec', [AuthMiddleware::class]],
    'admin/specifications/delete/{id}'  => [ProductsController::class, 'deleteProductSpec', [AuthMiddleware::class]],

    // Categories
    'admin/categories/new'              => [CategoriesController::class, 'store', [AuthMiddleware::class]],
    'admin/categories/edit/{id}'        => [CategoriesController::class, 'edit', [AuthMiddleware::class]],
    'admin/categories/update/{id}'      => [CategoriesController::class, 'update', [AuthMiddleware::class]],
    'admin/categories/delete/{id}'      => [CategoriesController::class, 'delete', [AuthMiddleware::class]],

    // Discontinued
    'admin/discontinued/new'         => [DiscontinuedController::class, 'store', [AuthMiddleware::class]],
    'admin/discontinued/update/{id}' => [DiscontinuedController::class, 'edit', [AuthMiddleware::class]],
    'admin/discontinued/delete/{id}' => [DiscontinuedController::class, 'delete', [AuthMiddleware::class]],

    // Documents
    'admin/documents/upload'        => [DocumentsController::class, 'upload', [AuthMiddleware::class]],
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