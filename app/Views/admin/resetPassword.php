<?php
use App\Controllers\Controller;
use App\Core\Flash;

$controller = new Controller();
$_SESSION['csrf'] = $controller->generateToken();
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h1>Password Reset</h1>
        <form action="/admin/reset/process" method="post">
            <div class="form-group mb-3">
                <label class="mb-2" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" readonly value="<?php if (!empty($email)) echo htmlspecialchars($email) ?>">
            </div>
            <div class="form-group mb-3">
                <label class="mb-2" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password">
            </div>
            <div class="form-group mb-3">
                <label class="mb-2" for="confirm_password">Confirm Password</label>
                <input class="form-control" type="password" id="confirm_password" name="confirm_password"">
            </div>
            <div class="form-group mb-3">
                <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf'] ?>">
                <input type="hidden" name="token" value="<?php if (!empty($token)) echo htmlspecialchars($token) ?>">
                <button class="btn btn-primary" type="submit">Submit</button>
            </div>
        </form>
    </div>
</div>