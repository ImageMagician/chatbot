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
<form action="/admin/forgot/process" method="post">
    <h1>Forgot Password</h1>
    <p>Fill out your email address. If your account is found in the system, we will email you a link to reset your password.</p>
    <p>
        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="">
    </p>
    <p>
        <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf'] ?>">
        <button type="submit" name="submit">Log In</button>
    </p>
</form>