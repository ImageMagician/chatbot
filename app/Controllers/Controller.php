<?php

namespace App\Controllers;

use PDO;
use App\Core\Database;
use Random\RandomException;

class Controller
{
    protected function renderView($viewPath, $data = []) :void {
        extract($data);

        // view output
        ob_start();
        include __DIR__ . "/../Views/$viewPath.php";
        $content = ob_get_clean();

        include __DIR__ . "/../Views/layouts/main.php";
    }

    protected function renderAdminView($viewPath, $data = []) : void {
        extract($data);

        // view output
        ob_start();
        include __DIR__ . "/../Views/admin/$viewPath.php";
        $content = ob_get_clean();

        include __DIR__ . "/../Views/layouts/admin.php";
    }

    public static function generateToken() : string {
        try {
            $bytes = random_bytes( 32 );
            $token = bin2hex( $bytes );
        }
        catch ( RandomException $e ) {
            return "Could not generate random token: " . $e->getMessage();
        }
        return $token;
    }

    protected function pdo() : PDO {
        return Database::getConnection();
    }
}