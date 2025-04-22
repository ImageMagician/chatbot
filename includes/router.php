<?php

$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

if ($uri === '/' || $uri === '/index') {
    require_once __DIR__ . '/../app/views/index.php';
}