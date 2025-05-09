<?php
?>
<div class="container">
   <h1>Products List</h1>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Product Link</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($products as $product) : ?>
            <tr>
                <td><a href="/admin/products/<?= $product['id'] ?>" title="Edit"><?= htmlspecialchars($product['product_name']); ?></a></td>
                <td>
                    <?php foreach ($categories as $category) : ?>
                    <?php if ($category['id'] == $product['category']) : ?>
                    <?= htmlspecialchars($category['category_name']); ?>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </td>
                <td><?= htmlspecialchars($product['product_link']); ?></td>
            </tr>

        <?php endforeach; ?>

        </tbody>
    </table>
</div>
