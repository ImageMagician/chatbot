<?php
/*
 * Layout template: Admin
 */
use App\Core\Flash;
use App\Controllers\Controller;

$title = $title ?? '';
$content = $content ?? '';

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo ($title) ?? 'Admin Portal' ?></title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/css/admin.css?v=20250617">
</head>
<body>
    <main class="px-3 pb-5">
        <div class="container">
            <nav class="navbar navbar-expand w-100">
                <h1 class="navbar-brand h3">ChatGPT Admin Portal</h1>
                <?php if (!empty($_SESSION['user'])) : ?>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown">
                            <a href="#"
                               id="userDropDown"
                               class="nav-link dropdown-toggle"
                               role="button"
                               data-toggle="dropdown"
                               aria-haspopup="true"
                               aria-expanded="false">
                                <?= $_SESSION['user']['first_name']; ?>
                                <?= $_SESSION['user']['last_name']; ?>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropDown">
                                <a class="dropdown-item" href="/admin/users">Users</a>
                                <a class="dropdown-item" href="/admin/threads">Threads</a>
                                <form class="form-inline dropdown-item" action="/admin/logout" method="post">
                                    <input type="submit" class="d-block border-0 w-100 bg-transparent text-start pl-0" style="padding-right:100%" value="Logout">
                                </form>
                           </div>
                        </li>
                    </ul>
                <?php endif; ?>
            </nav>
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
                        <li class="breadcrumb-item active" aria-current="page"><span><?= $segDisplay ?></span></li>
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
    <!-- jQuery (required for Bootstrap 4) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

    <!-- Popper.js (needed for dropdown positioning) -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</html>
