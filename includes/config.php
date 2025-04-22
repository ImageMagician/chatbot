<?php

function renderView($viewPath, $data = []) {
    extract($data);

    // view output
    ob_start();
    include __DIR__ . "/../app/views/$viewPath.php";
    $content = ob_get_clean();

    include __DIR__ . "/../app/views/layouts/main.php";
}

function renderAdminView($viewPath, $data = []) {
    extract($data);

    // view output
    ob_start();
    include __DIR__ . "/../app/views/admin/$viewPath.php";
    $content = ob_get_clean();

    include __DIR__ . "/../app/views/layouts/admin.php";
}