<?php
$product = $product ?? array();
?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 id="products-product_name-<?php echo $product['id'] ?>" class="h3 flex-grow editable">
                <?php echo $product['product_name'] ?>
            </h1>
            <form class="deleteButton" action="/admin/products/delete/<?php echo $product['id'] ?>" method="post">
                <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
                <button type="submit" class="btn btn-secondary btn-small mr-2">Delete</button>
            </form>
            <form action="/admin/discontinued/new" method="post">
                <input type="hidden" name="product" value="<?php echo $product['id'] ?>">
                <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
                <button type="submit" class="btn btn-secondary btn-small mr-2">Discontinue</button>
            </form>
            <button id="addNewSpec" class="btn btn-secondary btn-small">New Spec</button>
        </div>
        <div id="addNewForm" class="my-3 rounded-3 p-3 d-none">
            <div class="d-flex justify-content-between">
                <h2 class="h5">Add Specification</h2>
                <button id="formClose" class="btn btn-secondary btn-small btn-square"><i class="local-delete"></i></button>
            </div>
            <form action="/admin/specifications/new" method="post">
                <div class="form-group mb-2">
                    <label for="spec_key" class="mb-1"><strong>Property</strong></label>
                    <input type="text" name="spec_key" id="spec_key" class="form-control">
                </div>
                <div class="form-group mb-2">
                    <label for="spec_value" class="mb-1"><strong>Value</strong></label>
                    <input type="text" name="spec_value" id="spec_value" class="form-control">
                </div>
                <input type="hidden" name="product_id" value="<?php echo $product['id'] ?>">
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </div>
        <table class="table table-striped">
            <thead>
            <tr>
                <th></th>
                <th class="w-25">Property</th>
                <th class="w-75">Value</th>
            </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <td class="noEdit">Category</td>
                    <?php foreach ($categories as $category) : ?>
                        <?php if ($category['id'] === $product['category']) : ?>
                           <td id="products-category-<?php echo $product['id'] ?>" class="editable" data-original-value="<?php echo $category['category_name'] ?>">
                                <?php echo $category['category_name'] ?>
                            </td>
                        <?php endif; ?>
                    <?php endforeach ?>
                </tr>
                <tr>
                    <td></td>
                    <td class="noEdit">Product Link</td>
                    <td id="products-product_link-<?php echo $product['id'] ?>" class="editable" data-original-value="<?php echo $product['product_link'] ?>">
                        <?php if ( !empty( $product['product_link'] ) ) {
                            echo $product['product_link'];
                        } else {
                            echo '&nbsp;';
                        }
                        ?>
                    </td>
                </tr>
            <?php foreach ($specs as $spec) : ?>
                <tr>
                    <td>
                        <form class="deleteButton" action="/admin/specifications/delete/<?php echo $spec['id'] ?>" method="post">
                            <input type="hidden" name="product_id" value="<?php echo $product['id'] ?>">
                            <button type="submit" class="btn btn-secondary btn-small btn-square"><i class="local-delete"></i></button>
                        </form>
                    </td>
                    <td class="editable" data-original-value="<?php echo $spec['spec_key'] ?>" id="specifications-spec_key-<?php echo $spec['id'] ?>"><?php echo $spec['spec_key'] ?></td>
                    <td class="editable" data-original-value="<?php echo $spec['spec_value'] ?>" id="specifications-spec_value-<?php echo $spec['id'] ?>"><?php echo $spec['spec_value'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Show/hide the spec form
    // Autofocus on the input field if opened.
    document.getElementById('addNewSpec').addEventListener('click', formToggle, false);
    document.getElementById('formClose').addEventListener('click', formToggle, false);
    function formToggle() {
        const newForm = document.getElementById('addNewForm');
        newForm.classList.toggle('d-none');
        if (!newForm.classList.contains('d-none')) {
            document.getElementById('spec_key').focus();
        }
    }
</script>
<script src="/js/inlineEdit.js"></script>
<script src="/js/deleteVerify.js"></script>
