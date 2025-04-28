<?php
use App\Controllers\Controller;

// Generate CSRF token on each  admin page
$controller = new Controller;
try {
    $_SESSION['csrf'] = $controller->generateToken();
} catch (\Exception $e) {
    echo $e->getMessage();
}
?>
<form action="/admin/signin" method="post">
    <p>
        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="">
    </p>
    <p>
        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        <br />
        <a href="/admin/forgot">Forgot Password?</a>
    </p>
    <p>
        <input type="hidden" name="form_type" value="admin_login">
        <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf'] ?>">
        <button type="submit" name="submit">Log In</button>
    </p>
</form>