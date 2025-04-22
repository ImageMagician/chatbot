<?php
/*
 * Layout template: Admin
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["admin_id"]) && empty($_COOKIE['lefaqadmin'])) {
    header("location: login.php");
    die();
}

require_once(__DIR__ . '/../../../src/Csrf.php');
require_once(__DIR__ . '/../../../src/Users.php');
require_once(__DIR__ . '/../../../src/SystemMessages.php');

$csrf = new Csrf();

try {
    $_SESSION['csrf'] = $csrf->generateToken();
} catch (\Random\RandomException $e) {
    die($e->getMessage());
}

$User = new Users();
$user_check = $User->verifyAdminLogin($_SESSION['admin_id'], $_COOKIE['lefaqadmin']);
if (!$user_check) {
    header("location: login.php");
}


$system_messages = new SystemMessage();
$general_messages = $system_messages->getGeneralMessages();
$categories = $system_messages->getCategories();
$products = $system_messages->getProductsSpecs();
$discontinued = $system_messages->getDiscontinuedProducts();

if (empty($title)) $title = 'Lion Energy Chat';
if (empty($content)) $content = '';

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo $title ?>></title>
    <link rel="stylesheet" href="//<?php echo $_SERVER['SERVER_NAME']; ?>/css/admin.css">
</head>
<body>
    <main>
        <div class="container">
            <h1>ChatGPT Admin Portal</h1>
        </div>
        <?php if (isset($_SESSION["flash"])) : ?>
            <p>
                <?php echo $_SESSION["flash"]; ?>
            </p>
        <?php endif; ?>
        <?php echo $content ?>
    </main>
    <script type="text/javascript" src="//<?php echo $_SERVER['SERVER_NAME']; ?>/js/admin.js"></script>
</body>
</html>
