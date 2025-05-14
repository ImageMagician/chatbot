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

    /**
     * @throws RandomException
     */
    public static function generateToken() : string {
        return bin2hex(random_bytes(32));
    }

    protected function pdo() : PDO {
        return Database::getConnection();
    }
}