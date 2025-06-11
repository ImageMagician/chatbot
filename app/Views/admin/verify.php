<?php

use App\Controllers\UsersController;

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!$_GET['token'] && !$_GET['email']) {
    header('location: ' . __DIR__ . '/login.php');
}

require_once __DIR__ . '/../src/Users.php';
require_once __DIR__ . '/../src/Csrf.php';
$User = new UsersController();
$Csrf = new Csrf();

$user = $User->userEmailVerification($_GET['email'], $_GET['token']);
try {
    $_SESSION['csrf'] = $Csrf->generateToken();
} catch (\Random\RandomException $e) {
    die($e->getMessage());
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lion Energy ChatGPT Admin: Verify User</title>
</head>
<body>
<?php if (empty($user)) : ?>
No user found. Please review your email verification link and try again.
<?php else : ?>
<h1>Account Setup</h1>
<p>Please correct any information and set your password.</p>
<?php if (isset($_SESSION['flash'])) : ?>
    <p>
        <?php echo $_SESSION['flash']; ?>
    </p>
<?php endif; ?>

    <?php if (isset($_SESSION['error'])) : ?>
    <p>
        <?php echo $_SESSION['error']; ?>
    </p>
<?php endif; ?>
<form action="" method="post">
    <p>
        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?php echo $user['email'] ?>" readonly tabindex="2">
    </p>
    <p>
        <label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" value="<?php echo $user['first_name'] ?>" tabindex="0">
    </p>
    <p>
        <label for="last_name">Last Name</label>
        <input type="text" id="last_name" name="last_name" value="<?php echo $user['last_name'] ?>" tabindex="1">
    </p>
    <p>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" tabindex="3">
    </p>
    <p>
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" tabindex="4">
    </p>
    <p>
        <input type="hidden" name="form_type" value="password_creation">
        <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
        <button type="submit" name="submit" tabindex="5">Set Password</button>
    </p>
</form>
<?php endif; ?>
</body>
</html>
<?php unset($_SESSION['flash']); ?>
<?php unset($_SESSION['error']); ?>
