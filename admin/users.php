<?php
    if ( session_status() == PHP_SESSION_NONE ) {
        session_start();
    }

    require_once( __DIR__ . '/../src/Users.php');
    $User = new Users();
    $users = $User->getUsers();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lion Energy ChatGPT Admin: Users</title>
    <link rel="stylesheet" href="/public/css/main.css" type="text/css">
</head>
<body>
<div class="flex w-100 align-items-center">
    <h1 class="flex-grow">Users</h1>
    <button class="btn-standard flex-shrink-1">Add User</button>
</div>
<?php if (isset($_SESSION['flash'])) : ?>
<div class="alert">
    <?php echo $_SESSION['flash']; ?>
</div>
<?php endif ?>
<div id="new_user">
    <form action="process.php" method="post">
        <p>
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name">
        </p>
        <p>
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name">
        </p>
        <p>
            <label for="email">Email</label>
            <input type="text" id="email" name="email">
        </p>
        <p>
            <input type="hidden" name="form_type" value="new_user">
            <button type="submit" name="submit">Submit</button>
        </p>
    </form>
</div>
<?php if (!empty($users)): ?>
<table>
    <?php foreach ($users as $user) : ?>
    <tr>
        <td>
            <a href="#">Edit</a>
            <a href="#">Delete</a>
        </td>
        <td>
            <?php echo $user['first_name'] ?>
        </td>
        <td>
            <?php echo $user['last_name'] ?>
        </td>
        <td>
            <?php echo $user['email'] ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php else : ?>
    No users in system.
<?php endif; ?>
</body>
</html>
<?php unset($_SESSION['flash']); ?>