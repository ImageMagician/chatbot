<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION["admin_id"]) && empty($_COOKIE['lefaqadmin'])) {
    header("location: login.php");
    die();
}

require_once (__DIR__ . '/../src/Csrf.php');
require_once (__DIR__ . '/../src/Users.php');

$csrf = new Csrf();
try {
    $_SESSION['csrf'] = $csrf->generateToken();
} catch (\Random\RandomException $e) {
    die($e->getMessage());
}

$User = new Users();
$user_check = $User->verifyAdminLogin($_SESSION['admin_id'], $_COOKIE['lefaqadmin']);
if (!$user_check) {
    header("location: login.php");
}

require_once (__DIR__ . '/../src/SystemMessages.php');

$system_messages  = new SystemMessage();
$general_messages = $system_messages->getGeneralMessages();
$categories       = $system_messages->getCategories();
$products         = $system_messages->getProductsSpecs();
$discontinued     = $system_messages->getDiscontinuedProducts();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/public/css/admin.css">
    <title>Lion Energy ChatGPT Admin</title>
</head>
<body>
    <div class="container">
        <h1>ChatGPT Admin Portal</h1>
        <?php if (isset($_SESSION["flash"])) : ?>
        <p>
            <?php echo $_SESSION["flash"]; ?>
        </p>
        <?php endif; ?>
        <div class="flex align-items-center">
            <h2 class="flex-grow">System Messages</h2>
            <button class="new-button" id="new_systemMessage">New System Message</button>
        </div>
        <table>
            <thead>
            <tr>
                <th></th>
                <th>Message</th>
            </tr>
            </thead>
            <tbody>
                <?php foreach ($general_messages as $message): ?>
                <tr>
                    <td style="white-space: nowrap">
                        <button id="editSystemMessage_<?php echo $message['id'] ?>" class="editSystemMessage">Edit</button>
                        <form action="process.php" method="post" class="inline-block">
                            <input type="hidden" name="form_type" value="deleteSystemMessage">
                            <input type="hidden" name="message_id" value="<?php echo $message['id'] ?>">
                            <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
                            <button type="submit" name="submit">Delete</button>
                        </form>
                    </td>
                    <td>
                        <span id="systemMessage_<?php echo $message['id'] ?>">
                            <?php echo $message['message'] ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <div class="flex align-items-center">
            <h2 class="flex-grow">Categories</h2>
            <button class="new-button" id="new_category">New Category</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th>Categories</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                <tr>
                    <td style="white-space: nowrap">
                        <button class="editCategory" id="editCategory_<?php echo $category['id'] ?>">Edit</button>
                        <form action="process.php" method="post" class="inline-block">
                            <input type="hidden" name="form_type" value="deleteCategory">
                            <input type="hidden" name="category_id" value="<?php echo $category['id'] ?>">
                            <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
                            <button type="submit" name="submit">Delete</button>
                        </form>
                    </td>
                    <td id="category_<?php echo $category['id'] ?>">
                        <?php echo $category['category_name'] ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h2>Products &amp; Specs</h2>
        <?php foreach ($products as $key => $product): ?>
        <div class="flex align-items-center">
            <h3 id="productTitle_<?php echo $product['id'] ?>"><?php echo $key ?></h3>
            <button class="editProduct" id="editProduct_<?php echo $product['id'] ?>">Edit Product</button>
        </div>
        <table>
            <tbody>
                <?php foreach ($product as $spec_key => $spec): ?>
                    <?php if ($spec_key !== 'id') : ?>
                    <tr>
                        <td style="white-space: nowrap">
                            <button class="editSpec" id="editSpec_<?php echo $product['id'] ?>_<?php echo $spec_key ?>">Edit</button>
                            <a href="delete.php">Delete</a>
                        </td>
                        <td>
                            <?php echo $spec_key ?>
                        </td>
                        <td id="spec_<?php echo $product['id']?>_<?php echo $spec_key?>_message">
                            <?php echo $spec ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                <?php endforeach ?>
            </tbody>
        </table>
        <?php endforeach; ?>

        <h2>Discontinued Products</h2>
        <table>
            <tbody>
                <?php foreach ($discontinued as $dis): ?>
                <tr>
                    <td style="white-space: nowrap">
                        <a href="edit.php">Edit</a>
                        <a href="delete.php">Delete</a>
                    </td>
                    <td>
                        <?php echo $dis['product_name'] ?>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

</body>
</html>
<?php unset($_SESSION["flash"]); ?>
