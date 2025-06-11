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
        <h1 class="h3">Forgot Password</h1>
        <p>Fill out your email address. If your account is found in the system, we will email you a link to reset your password.</p>
        <form action="/admin/forgot/process" method="post">
            <p class="form-group">
                <label for="email" class="mb-2">Email</label>
                <input type="text" id="email" name="email" value="" class="form-control">
            </p>
            <p>
                <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf'] ?>">
                <button type="submit" name="submit" class="btn btn-primary">Log In</button>
            </p>
        </form>
    </div>
</div>
