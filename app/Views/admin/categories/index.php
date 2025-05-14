<div class="d-flex justify-content-between align-items-center">
    <h2 class="h3">Categories</h2>
    <button id="addNew" class="btn btn-secondary btn-small">New Category</button>
</div>
<div id="addNewForm" class="my-3 p-4 rounded-3 d-none" style="border:3px solid #ffcf51"></div>

<?php if (empty($categories)) : ?>
    <p>No categories were found.</p>
<?php else : ?>

    <table class="table table-striped">
    <thead>
        <tr>
            <th></th>
            <th class="w-15">Category</th>
            <th>Associated Products</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $category) : ?>
        <tr>
            <td>
                <form class="deleteButton" method="post" action="/admin/categories/delete/<?php echo $category['id'] ?>">
                    <button type="submit" name="submit" class="btn btn-secondary btn-small btn-square"><i class="fa-solid fa-xmark"></i></button>
                </form>
            </td>
            <td id="categories-category_name-<?php echo $category['id'] ?>" class="text-nowrap editable">
                <?php echo $category['category_name'] ?>
            </td>
            <td>
                <?php foreach ($products as $product) : ?>
                <?php if ($product['category'] == $category['id']) : ?>
                    <a href="/admin/products/<?php echo $product['id']; ?>" class="me-1 btn-small btn-simple btn"
                        ><?php
                            echo $product['product_name'];
                    ?></a>
                <?php endif; ?>
                <?php endforeach; ?>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
<?php endif; ?>

<?php if (!empty($productsNoCategories)) : ?>
    <h3>Products without a category</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Product</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productsNoCategories as $product) : ?>
            <tr>
                <td>
                    <a href="/admin/products/<?php echo $product['id']; ?>" class="mx-2 btn-small btn-simple btn"
                        ><?php
                            echo $product['product_name'];
                    ?></a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php endif; ?>

<script>
    const addNew = document.getElementById('addNew');
    addNew.addEventListener('click', () => {
        const addNewForm = document.createElement('form');
        addNewForm.method = 'post';
        addNewForm.action = '/admin/categories/new';

        const h3 = document.createElement('h3');
        h3.classList.add('h5');
        h3.innerText = 'Add New Category';

        const input1 = document.createElement('input');
        input1.name = 'category_name';
        input1.type = 'text';
        input1.classList.add('form-control');
        input1.placeholder = 'Category Name';
        input1.required = true;

        const input2 = document.createElement('input');
        input2.name = 'submit';
        input2.type = 'submit';
        input2.classList.add('btn', 'btn-primary', 'mt-3');
        input2.value = 'Add';

        addNewForm.appendChild(h3);
        addNewForm.appendChild(input1);
        addNewForm.appendChild(input2);

        const formContainer = document.getElementById('addNewForm');
        formContainer.appendChild(addNewForm);
        formContainer.classList.remove('d-none');
    })
</script>

<script src="/js/inlineEdit.js"></script>
<script src="/js/deleteVerify.js"></script>