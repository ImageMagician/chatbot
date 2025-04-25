<?php

namespace App\Core;
use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {

        $host = "127.0.0.1:3306";
        $dbname = 'aifaq';
        $username = "root";
        $password = '';
        try {
            self::$instance = new PDO("mysql:host={$host};dbname={$dbname}", $username, $password,[PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION]);
        } catch (PDOException $e) {
            var_dump($e);
            die();
        }

        return self::$instance;
    }
}