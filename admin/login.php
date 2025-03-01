<?php
    session_start();
    require_once($_SERVER['DOCUMENT_ROOT'].'/src/Csrf.php');
    $csrf = new Csrf();
    $_SESSION['csrf'] = $csrf->generateToken();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lion Energy ChatGPT Admin</title>
</head>
<body>
<?php if(isset($_SESSION['flash'])) : ?>
<p>
    <?php echo $_SESSION['flash']; ?>
</p>
<?php endif; ?>
<form action="process.php" method="post">
    <p>
        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="">
    </p>
    <p>
        <label for="password">Password</label>
        <input type="password" id="password" name="password">
    </p>
    <p>
        <input type="hidden" name="form_type" value="admin_login">
        <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf'] ?>">
        <button type="submit" name="submit">Log In</button>
    </p>
</form>
</body>
</html>
<?php unset($_SESSION['flash']); ?>