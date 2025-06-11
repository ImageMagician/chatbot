<?php
    $categories = $categories ?? array();
    $products = $products ?? array();
    $discontinued = $discontinued ?? array();
    $general_messages = $general_messages ?? array();
?>
<div class="row mb-3">
    <div class="col-md-4 col-sm-6">
        <div class="h-100 bg-light border">
            <div class="flex align-items-center justify-content-between p-3 border-bottom">
                <h2 class="flex-grow h6 mb-0">CATEGORIES</h2>
                <a href="/admin/categories" class="btn btn-secondary btn-small" style="font-size:0.675rem">VIEW ALL</a>
            </div>
            <div class="mx-height-panels">
                <table class="table table-striped">
                     <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td id="category_<?php echo $category['id'] ?>">
                                <a href="/admin/products/<?= $category['id'] ?>" class="text-decoration-none"><?php echo $category['category_name'] ?></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="h-100 bg-light border">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <h2 class="h6 mb-0">
                    PRODUCTS
                </h2>
                <a href="/admin/products" class="btn btn-secondary btn-small" style="font-size:0.675rem">VIEW ALL</a>
            </div>
            <div class="mx-height-panels">
                <table class="table table-striped">
                    <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td id="productTitle_<?php echo $product['id'] ?>">
                                <a class="text-decoration-none" href="/admin/products/<?= $product['id'] ?>"><?php echo $product['product_name'] ?></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="h-100 bg-light border mb-3 mb-md-3">
            <div class="flex justify-content-between align-items-center p-3 border-bottom">
                <h2 class="h6 mb-0">DISCONTINUED PRODUCTS</h2>
                <a href="/admin/discontinued_products" class="btn btn-secondary btn-small" style="font-size:0.675rem">VIEW ALL</a>
            </div>
            <div class="mx-height-panels">
                <table class="table table-striped mb-0">
                    <tbody>
                        <?php foreach ($discontinued as $dis): ?>
                        <tr>
                            <td>
                                <a href="/admin/products/<?= $dis['id'] ?>" class="text-decoration-none"><?php echo $dis['product_name'] ?></a>
                            </td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="row mb-3">
    <div class="col-12">
        <div class="flex align-items-center mb-2">
            <h2 class="flex-grow h4">System Messages</h2>
            <button id="addNew" class="new-button btn btn-secondary btn-small" title="Add a new system message" aria-label="Add a new system message">
                New Message
            </button>
        </div>
        <div id="addNewForm" class="p-3 mb-3 rounded-3 d-none">
            <form action="/admin/general_messages/new" method="post">
                <div class="d-flex align-items-center">
                    <h3 class="h5 strong flex-grow">Add New Message</h3>
                    <button id="formClose" class="btn btn-secondary btn-small btn-square"><i class="local-delete"></i></button>
                </div>
                <div class="form-group mb-3">
                    <label for="message" class="mb-2"><strong>Message</strong></label>
                    <input type="text" id="message" name="message" class="form-control" placeholder="Enter a new system message" required>
                </div>
                <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
                <button type="submit" name="submit" class="btn btn-primary btn-small">Add New Message</button>
            </form>
        </div>
        <table class="table table-striped">
            <tbody>
            <?php foreach ($general_messages as $message): ?>
                <tr>
                    <td style="white-space: nowrap">
                        <form class="deleteButton inline-block" action="/admin/general_messages/delete/<?php echo $message['id'] ?>" method="post">
                            <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
                            <button type="submit" name="submit" class="btn btn-secondary btn-small btn-square"><i class="local-delete"></i></button>
                        </form>
                    </td>
                    <td id="general_messages-message-<?php echo $message['id'] ?>" class="editable">
                            <?php echo $message['message'] ?>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('addNew').addEventListener('click', formToggle);
    document.getElementById('formClose').addEventListener('click', formToggle);
    function formToggle() {
        const formContainer = document.getElementById('addNewForm');
        formContainer.classList.toggle('d-none');

        if (!formContainer.classList.contains('d-none')) {
            document.getElementById('message').focus();
        }
    }
</script>
<script src="/js/inlineEdit.js"></script>
<script src="/js/deleteVerify.js"></script>