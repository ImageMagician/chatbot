<?php
/*
 * Layout template: Admin
 */
use App\Core\Flash;
use App\Controllers\Controller;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo ($title) ?? 'Admin Portal' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <main class="px-3 pb-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center py-3">
                <h1 class="h3">ChatGPT Admin Portal</h1>
                <?php if (!empty($_SESSION['user'])) : ?>
                <form action="/admin/logout" method="post">
                    <button type="submit" class="btn btn-primary">Logout</button>
                </form>
                <?php endif; ?>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">

            <?php
                $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
                $uri = explode('/', $uri);
                $uri = array_filter($uri, fn($value) => $value !== '');
                $crumb = ''; ?>
                <?php foreach ($uri as $segment) : ?>
                    <?php $segDisplay = ucwords(str_replace('_', ' ', $segment)); ?>
                    <?php if ($segment !== end($uri)) : ?>
                        <?php $crumb .= '/' . $segment; ?>
                        <li class="breadcrumb-item"><a href="<?= $crumb ?>"><?php echo $segDisplay ?></a></li>
                    <?php else : ?>
                        <li class="breadcrumb-item active" aria-current="page"><span><?php echo $segDisplay ?></span></li>
                    <?php endif; ?>
                <?php endforeach; ?>
                </ol>
            </nav>
            <?php if ($msg = Flash::get('success')): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>
            <?php if ($msg = Flash::get('error')): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>

            <?php echo $content ?>
        </div>
    </main>
    <?php //  <script type="text/javascript" src="/js/admin.js"></script> ?>
</body>
</html>
