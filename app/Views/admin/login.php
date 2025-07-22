<?php
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <form action="/admin/signin" method="post">
            <p class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" value="" class="form-control" tabindex="1">
            </p>
            <p class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" tabindex="2">
                <a class="mt-3 text-decoration-none" style="font-size:.75rem" href="/admin/forgot" tabindex="4">Forgot Password?</a>
            </p>
            <p>
                <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf'] ?>">
                <button type="submit" class="btn btn-primary" tabindex="3">Log In</button>
            </p>
        </form>
    </div>
</div>
