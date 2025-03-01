<?php
if ( session_status() == PHP_SESSION_NONE ) {
    session_start();
}

if (!isset($_SERVER['HTTP_REFERER'])) {
    header("Location: /index.php");
    die();
}

if (!isset($_POST['submit']) || !isset($_POST['form_type'])) {
    $_SESSION['flash'] = 'All fields are required.';
    header("location: /admin/index.php");
    die();
}

if (empty($_SESSION['csrf']) || empty($_POST['csrf']) || ($_SESSION['csrf'] !== $_POST['csrf'])) {
    $_SESSION['flash'] = 'Missing security measures.';
    header("location: /admin/index.php");
    die();
}

require_once ( $_SERVER['DOCUMENT_ROOT'] . '/src/Users.php');
$User = new Users();

require_once ( $_SERVER['DOCUMENT_ROOT'] . '/src/SystemMessages.php');
$System = new SystemMessage();

if ($_POST['form_type'] === "admin_login") {
    try {
        $user = $User->userLogin($_POST);
        if (!$user) {
            $_SESSION['flash'] = 'Login information does not match credentials.';
            header('Location: /admin/login.php');
            die();
        }
        $_SESSION['flash'] = 'Successfully logged in.';
        header("Location: /admin/index.php");
        die();
    }
    catch (Exception $e) {
        $_SESSION['flash'] = "Login: " . $e->getMessage();
        header('Location: /admin/login.php');
    }

    die();
}

elseif ($_POST['form_type'] === "new_user") {
    try {
        $User->createUser($_POST['first_name'], $_POST['last_name'], $_POST['email']);
        $_SESSION['flash'] = "New user added.";
    }
    catch (Exception $e) {
        $_SESSION['flash'] = $e->getMessage();
    }
    header("location: /index.php");
    die();
}

elseif ($_POST['form_type'] === "password_creation") {
    $err = false;
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $_SESSION['flash'] = "Passwords do not match.";
        header("location: " . $_SERVER['HTTP_REFERER']);
        die();
    }
    $_POST['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $user = array();

    // Check for existing user
    try {
        $user = $User->getSingleUser($_POST['email']);
    }
    catch (Exception $e) {
        $_SESSION['error'] = 'Get single user: ' . $e->getMessage();
        $err = true;
    }

    if (!$user) {
        $_SESSION['flash'] = 'User not found.';
        $err = true;
    }

    $update = false;

    // if User is found, update them with $_POST
    try {
        $update = $User->updateUser($_POST, $user['id']);
    }
    catch (Exception $e) {
        $_SESSION['flash'] = $e->getMessage();
        $err = true;
    }

    if (!$update) {
        $err = true;
    }

    $deleteVerification = false;
    try {
        $deleteVerification = $User->deleteEmailVerification($user['id']);
    }
    catch (Exception $e) {
        $_SESSION['flash'] = $e->getMessage();
        $err = true;
    }

    if (!$deleteVerification) {
        $err = true;
    }

    if ($err) {
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
    else {
        header("location: /admin/login.php");
    }
    die();
}

elseif ($_POST['form_type'] === 'new_systemMessage') {
    try {
        $insert = $System->newGeneralMessage($_POST);
        if (!$insert) {
            $_SESSION['flash'] = "System message failed to be added.";
        }
        else {
            $_SESSION['flash'] = "System message successfully added.";
        }
    }
    catch (Exception $e) {
        $_SESSION['flash'] = $e->getMessage();
    }

    header("location: /admin/index.php");
    die();
}

elseif ($_POST['form_type'] === 'editSystemMessage') {
    try {
        $update = $System->editGeneralMessage($_POST);
        if ($update) {
            $_SESSION['flash'] = "System message successfully edited.";
        }
        else {
            $_SESSION['flash'] = "System message failed to be edited.";
        }
    }
    catch (Exception $e) {
        $_SESSION['flash'] = "Edit message: " . $e->getMessage();
    }
    header("location: /admin/index.php");
    die();
}

elseif ($_POST['form_type'] === 'deleteSystemMessage') {
    try {
        $delete = $System->deleteGeneralMessage($_POST['message_id']);
        if ($delete) {
            $_SESSION['flash'] = "System message successfully deleted.";
        }
        else {
            $_SESSION['flash'] = "System message failed to delete.";
        }
    }
    catch (Exception $e) {
        $_SESSION['flash'] = "Delete message: " . $e->getMessage();
    }
    header("location: /admin/index.php");
    die();
}

elseif ($_POST['form_type'] === 'new_category') {
    try {
        $add = $System->addCategory($_POST);
        if ($add) {
            $_SESSION['flash'] = "New category added.";
        }
        else {
            $_SESSION['flash'] = "New category failed to be added.";
        }
    }
    catch (Exception $e) {
        $_SESSION['flash'] = $e->getMessage();
    }
    header("location: /admin/index.php");
    die();
}

elseif ($_POST['form_type'] === 'editCategory') {
    try {
        $update = $System->editCategory($_POST);
        if ($update) {
            $_SESSION['flash'] = "Category edited.";
        }
        else {
            $_SESSION['flash'] = "Category failed to be edited.";
        }
    }
    catch (Exception $e) {
        $_SESSION['flash'] = 'Category edit failed: ' . $e->getMessage();
    }

    header("location: /admin/index.php");
    die();
}

elseif ($_POST['form_type'] === 'deleteCategory') {
    try {
        $delete = $System->deleteCategory($_POST['category_id']);
        if ($delete) {
            $_SESSION['flash'] = "Category successfully deleted.";
        }
        else {
            $_SESSION['flash'] = "Category failed to delete.";
        }
    }
    catch (Exception $e) {
        $_SESSION['flash'] = "Delete category: " . $e->getMessage();
    }

    header("location: /admin/index.php");
    die();
}

elseif ($_POST['form_type'] === 'editProduct') {
    try {
        $update = $System->updateProduct($_POST);
        if ($update) {
            $_SESSION['flash'] = "Product edited.";
        }
        else {
            $_SESSION['flash'] = "Product failed to be edited.";
        }
    }
    catch (Exception $e) {
        $_SESSION['flash'] = 'Product update failure: ' . $e->getMessage();
    }
    header("location: /admin/index.php");
    die();
}

else {
    die("nothing to do");
}