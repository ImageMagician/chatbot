<?php

namespace App\Middleware;

class AuthMiddleware implements Middleware
{

    public function handle(): bool
    {
        // TODO: Implement handle() method.
        if (!isset($_SESSION['user'])) {
            header("Location: /admin/login");
            return false;
        }
        return true;
    }
}