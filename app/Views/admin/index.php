        <div class="flex align-items-center">
            <h2 class="flex-grow">System Messages</h2>
            <button class="new-button" id="newSystemMessage">New System Message</button>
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
                        <form action="/admin/system_message/delete" method="post" class="inline-block">
                            <input type="hidden" name="id" value="<?php echo $message['id'] ?>">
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
            <button class="new-button" id="newCategory">New Category</button>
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
                        <form action="/admin/category/delete" method="post" class="inline-block">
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
        <div class="flex align-items-center">
            <h2 class="flex-grow">Products</h2>
            <button class="new-button" id="newProduct">New Product</button>
        </div>
        <table>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td style="white-space: nowrap">
                            <a href="/admin/product/<?php echo $product['id']?>" class="editProduct" id="editProduct_<?php echo $product['id']; ?>">Edit</a>
                            <form action="/admin/product/delete" method="post" class="inline-block">
                                <input type="hidden" name="product_id" value="<?php echo $product['id'] ?>">
                                <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
                                <button type="submit" name="submit">Delete</button>
                            </form>
                        </td>
                        <td id="productTitle_<?php echo $product['id'] ?>">
                            <?php echo $product['product_name'] ?>
                        </td>
                        <?php foreach ($categories as $category): ?>
                            <?php if ($category['id'] == $product['category']): ?>
                                <td id="productCat_<?php echo $product['id'] ?>">
                                    <span id="productCatId_<?php echo $product['category'] ?>"><?php echo $category['category_name'] ?></span>
                                </td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <td id="productLink_<?php echo $product['id'] ?>">
                            <?php echo $product['product_link']; ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>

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