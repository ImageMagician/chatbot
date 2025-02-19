<?php

use Random\RandomException;

class Csrf
{
    public function __construct() {
    }

    /**
     * @throws RandomException
     */
    public function generateToken() : string {
        return bin2hex(random_bytes(32));
    }
}