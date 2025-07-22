<?php
$_SESSION['csrf'] = bin2hex(random_bytes(16));
$products = $products ?? array();
$discontinued = $discontinued ?? array();
?>
<div class="d-flex mb-3 align-items-center">
    <h1 class="h3 flex-grow">Discontinued Products</h1>
    <button id="addNewProduct" class="btn-small btn btn-secondary">Add New</button>
</div>
<div id="addNewForm" class="my-3 rounded-3 p-3 d-none">
    <form action="/admin/discontinued/new" method="post">
        <div class="d-flex align-items-center mb-3">
            <h3 class="h5 flex-grow">Discontinue Current Product</h3>
            <button id="closeForm" class="btn btn-secondary btn-square btn-small"><i class="local-delete"></i></button>
        </div>
        <div class="form-group mb-3">
            <label for="product" class="form-label">Product name</label>
            <select name="product" id="product" class="form-control">
                <option value="">Please select...</option>
                <?php foreach($products as $product):?>
                    <option value="<?php echo $product['id'] ?>"><?php echo $product['product_name'] ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary mb-0">Add</button>
    </form>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th></th>
            <th>Product name</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($discontinued as $discontinued_product):?>
        <tr>
            <td class="w-auto">
                <form class="deleteButton" action="/admin/discontinued/delete/<?php echo $discontinued_product['id'] ?>" method="post">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf'] ?>">
                    <button type="submit" class="btn btn-small btn-secondary btn-square" title="Delete product"><i class="local-delete"></i></button>
                </form>
            </td>
            <td id="discontinued_products-product_name-<?php echo $discontinued_product['id'] ?>" class="editable w-100"><?php echo $discontinued_product['product_name'] ?></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>

<script src="/js/inlineEdit.js"></script>
<script src="/js/deleteVerify.js"></script>
<script>
    document.getElementById('addNewProduct').addEventListener('click', formToggle);
    function formToggle() {
        document.getElementById('addNewForm').classList.toggle('d-none');
    }
</script>