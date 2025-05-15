<?php

?>

<div class="container">
    <div class="row">
        <div class="col-md-4 col-sm-6">
            <div class="h-100 bg-light border rounded-3 mb-3 mb-md-3 py-3 px-4">
                <div class="flex align-items-center">
                    <h2 class="flex-grow h4"><a href="/admin/categories" class="text-decoration-none">Categories</a></h2>
                </div>
                <div class="mx-height-300">
                    <table>
                         <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td id="category_<?php echo $category['id'] ?>">
                                    <?php echo $category['category_name'] ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="h-100 bg-light border rounded-3 mb-3 mb-md-3 py-3 px-4">
                <h2 class="h4"><a href="/admin/products" class="text-decoration-none">Products</a></h2>
                <div class="mx-height-300">
                <table>
                    <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td id="productTitle_<?php echo $product['id'] ?>">
                                <?php echo $product['product_name'] ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="h-100 bg-light border rounded-3 mb-3 mb-md-3 py-3 px-4">
                <h2 class="h4"><a href="/admin/discontinued_products" class="text-decoration-none">Discontinued Products</a></h2>
                <div class="mx-height-300">
                    <table>
                        <tbody>
                            <?php foreach ($discontinued as $dis): ?>
                            <tr>
                                <td>
                                    <?php echo $dis['product_name'] ?>
                                </td>
                            </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="row my-3">
        <div class="col-12">
            <div class="flex align-items-center mb-2">
                <h2 class="flex-grow h4">System Messages</h2>
                <button id="addNew" class="new-button btn btn-secondary btn-small" id="newSystemMessage" title="Add a new system message" aria-label="Add a new system message">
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
                        <label for="message"><strong>Message</strong></label>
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
                            <form class="deleteButton" action="/admin/general_messages/delete/<?php echo $message['id'] ?>" method="post" class="inline-block">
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