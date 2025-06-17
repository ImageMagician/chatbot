<?php

?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <h1 class="h3">Create Admin Account</h1>
        <form action="/admin/reset/process" method="post">
            <p class="form-group">
                <label for="email">Email</label>
                <input class="form-control" type="text" id="email" name="email" value="<?php if ( !empty( $user['email'] ) ) echo $user['email']; ?>" readonly>
            </p>
            <div class="row">
                <div class="col-sm-6 form-group mb-3">
                    <label for="first_name">First Name</label>
                    <input class="form-control" type="text" id="first_name" name="first_name" value="<?php if ( !empty( $user['first_name'] ) ) echo $user['first_name'] ?>"  readonly>
                </div>
                <div class="col-sm-6 form-group mb-3">
                    <label for="last_name">Last Name</label>
                    <input class="form-control" type="text" id="last_name" name="last_name" value="<?php if ( !empty( $user['last_name'] ) ) echo $user['last_name'] ?>" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 form-group mb-3">
                    <label for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password" tabindex="1">
                </div>
                <div class="col-sm-6 form-group mb-3">
                    <label for="confirm_password">Confirm Password</label>
                    <input class="form-control" type="password" id="confirm_password" name="confirm_password" tabindex="2">
                </div>
            </div>
            <p>
                <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
                <button type="submit" class="btn btn-primary" tabindex="3">Set Password</button>
            </p>
        </form>
    </div>
</div>
