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
                <h2 class="h4"><a href="/admin/discontinued" class="text-decoration-none">Discontinued Products</a></h2>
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
                <button class="new-button btn btn-secondary" id="newSystemMessage" title="Add a new system message" aria-label="Add a new system message">
                    +
                </button>
            </div>
            <table class="table table-striped">
                <tbody>
                <?php foreach ($general_messages as $message): ?>
                    <tr>
                        <td style="white-space: nowrap">
                            <button id="editSystemMessage_<?php echo $message['id'] ?>" class="editSystemMessage btn btn-secondary btn-small btn-square"><i class="fa-solid fa-pencil"></i></button>
                            <form action="/admin/system_message/delete" method="post" class="inline-block">
                                <input type="hidden" name="id" value="<?php echo $message['id'] ?>">
                                <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
                                <button type="submit" name="submit" class="btn btn-secondary btn-small btn-square"><i class="fa-solid fa-xmark"></i></button>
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
        </div>
    </div>
</div>

<script>
            const product_list = {
                <?php foreach ($products as $product): ?>
                "<?php echo $product['id'] ?>": "<?php echo $product['product_name'] ?>",
                <?php endforeach ?>
            };

            const category_list = {
                <?php foreach($categories as $category): ?>
                "<?php echo $category['id'] ?>": "<?php echo $category['category_name'] ?>",
                <?php endforeach; ?>
            }
        </script>