<?php
use App\Controllers\Controller;
use App\Core\Flash;

$controller = new Controller();
$_SESSION['csrf'] = $controller->generateToken();
?>
<h1>Password Reset</h1>
<form action="/admin/reset/process" method="post">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" readonly value="<?php if (!empty($email)) echo htmlspecialchars($email) ?>"><br />
    <label for="password">Password</label>
    <input type="password" id="password" name="password" value="<?php echo htmlspecialchars(Flash::get('password')) ?>"><br />
    <label for="confirm_password">Confirm Password</label>
    <input type="password" id="confirm_password" name="confirm_password" value="<?php echo htmlspecialchars(Flash::get('confirm_password')) ?>"><br />
    <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf'] ?>">
    <input type="hidden" name="token" value="<?php if (!empty($token)) echo htmlspecialchars($token) ?>">
    <button type="submit">Submit</button>
</form>

