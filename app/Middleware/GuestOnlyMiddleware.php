<?php

namespace App\Middleware;

class GuestOnlyMiddleware implements Middleware
{
    public function handle(): bool
    {
        // TODO: Implement handle() method.
        if (isset($_SESSION['user'])) {
            header("Location: /admin");
            return false;
        }
        return true;
    }
}