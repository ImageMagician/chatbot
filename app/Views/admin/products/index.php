<?php
var_dump($_SESSION['csrf']);
?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h3">Products List</h1>
        <button id="addNewProduct" class="btn btn-secondary btn-small">New Product</button>
    </div>
    <div id="addNewForm" class="my-3 p-3 rounded-3 d-none">
        <form action="/admin/products/new" method="post">
            <div class="form-group mb-2">
                <label for="product_name">Product Name</label>
                <input type="text" name="product_name" id="product_name" class="form-control">
            </div>
            <div class="form-group mb-2">
                <label for="category">Category</label>
                <select name="category" id="category" class="form-control">
                    <option value="">Please select...</option>
                    <?php foreach ($categories as $category) : ?>
                        <option value="<?php echo $category['id'] ?>"><?php echo $category['category_name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group mb-2">
                <label for="product_link">Product Web Link</label>
                <input type="text" name="product_link" id="product_link" class="form-control">
            </div>
            <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf'] ?>">
            <button type="submit" class="btn btn-primary mt-3">Add</button>
        </form>
    </div>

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
                <td><a class="text-decoration-none" href="/admin/products/<?= $product['id'] ?>" title="Edit"><?= htmlspecialchars($product['product_name']); ?></a></td>
                <td>
                    <?php foreach ($categories as $category) : ?>
                    <?php if ($category['id'] == $product['category']) : ?>
                    <?= htmlspecialchars($category['category_name']); ?>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </td>
                <td><a class="text-decoration-none" href="<?= htmlspecialchars($product['product_link']); ?>" target="_blank"><?= htmlspecialchars($product['product_link']); ?></a></td>
            </tr>

        <?php endforeach; ?>

        </tbody>
    </table>
</div>

<script>
    const addNewBtn = document.getElementById('addNewProduct');
    addNewBtn.addEventListener('click', ()=> {
        const form = document.getElementById('addNewForm');
        if (form.classList.contains('d-none')) {
            form.classList.remove('d-none');
        }
        else {
            form.classList.add('d-none');
        }
    })
</script>
