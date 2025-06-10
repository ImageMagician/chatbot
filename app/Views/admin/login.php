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
<div class="row justify-content-center">
    <div class="col-md-6">
        <form action="/admin/signin" method="post">
            <p class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" value="" class="form-control">
            </p>
            <p class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control">
                <a class="mt-3 text-decoration-none" style="font-size:.75rem" href="/admin/forgot">Forgot Password?</a>
            </p>
            <p>
                <input type="hidden" name="form_type" value="admin_login">
                <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf'] ?>">
                <button type="submit" name="submit" class="btn btn-primary">Log In</button>
            </p>
        </form>
    </div>
</div>
