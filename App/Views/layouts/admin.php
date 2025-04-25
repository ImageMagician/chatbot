<?php
/*
 * Layout template: Admin
 */
use App\Core\Flash;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo $title ?></title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <main>
        <div class="container">

            <h1>ChatGPT Admin Portal</h1>
            <?php if (!empty($_SESSION['user'])) : ?>
            <form action="/admin/logout" method="post">
                <button type="submit">Logout</button>
            </form>
            <?php endif; ?>
        </div>
        <?php if ($msg = Flash::get('success')): ?>
            <p><?php echo htmlspecialchars($msg) ?></p>
        <?php endif; ?>
        <?php if ($msg = Flash::get('error')): ?>
            <p><?php echo htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <?php echo $content ?>
    </main>
    <script type="text/javascript" src="/js/admin.js"></script>
</body>
</html>
