<?php

namespace App\Core;

class Flash
{
    public static function set(string $key, string $message) : void {
        $_SESSION['flash'][$key] = $message;
    }

    public static function setArray(string $key, array $message) : void {
        $_SESSION['flash'][$key] = $message;
    }

    public static function get(string $key) : ?string {
        if (isset($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]); // remove after showing
            return $message;
        }
        return null;
    }

    public static function has(string $key) : bool {
        return isset($_SESSION['flash'][$key]);
    }
}