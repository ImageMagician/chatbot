<?php

class DBConnect {
    private string $servername;
    private string $username;
    private string $password;
    
    public function __construct() {
        $this->servername = "127.0.0.1:3306";
        $this->username = "root";
        $this->password = '';
    }

    public function pdo() : string|PDO {
        try {
            $pdo = new PDO( "mysql:host={$this->servername};dbname=aifaq", $this->username, $this->password );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        }
        catch (PDOException $e) {
            var_dump($e);
            die();
        }
    }
}