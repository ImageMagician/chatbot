<?php
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 id="products-product_name-<?php echo $product['id'] ?>" class="h3 flex-grow editable"><?php echo $product['product_name'] ?></h1>
                <form class="deleteButton" action="/admin/products/delete/<?php echo $product['id'] ?>" method="post">
                    <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">
                    <button type="submit" class="btn btn-secondary btn-small me-3">Delete</button>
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
                        <label for="spec_key">Name</label>
                        <input type="text" name="spec_key" id="spec_key" class="form-control">
                    </div>
                    <div class="form-group mb-2">
                        <label for="spec_value">Value</label>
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
</div>

<script>
    /*
    const tds = document.querySelectorAll('.editable');
    tds.forEach(td => {
       td.addEventListener('click', setEditForm, true);
    });

    let currentlyEditing = null;
    let isSaving = false;

    function setEditForm(e) {
        const item = e.currentTarget;

        // set the td with the class "editing" so the pencil doesn't show up
        item.classList.add('editing');

        if (isSaving) return;

        if (currentlyEditing && currentlyEditing !== item) {
            cancelEdit(currentlyEditing);
        }

        if (item.querySelector('input')) return;

        const tdContent = item.textContent.trim();
        item.dataset.originalValue = tdContent;

        // clear the td and insert the form
        item.innerHTML = '';

        const eSplit = item.id.split('_');
        const id = eSplit[1];

        let keyValue;

        if ( eSplit[0] === 'specKey') {
            keyValue = 'spec_key';
        }
        else if ( eSplit[0] === 'specValue') {
            keyValue = 'spec_value';
        }
        else if ( item.classList.contains('productField') && eSplit[0] === 'productLink' ) {
            keyValue = 'product_link';
        }
        else if ( item.classList.contains('productField') && eSplit[0] === 'productCat') {
            keyValue = 'category';
        }

        /** @type {HTMLInputElement}
        let input1;
        let radio;
        let label;
        let radioP;

        if (keyValue !== 'category') {
            input1 = document.createElement('input');
            input1.value = tdContent;
        }
        else {
            input1 = document.createElement('div');
            input1.classList.add('position-relative');
            input1.innerHTML = tdContent;
            const dropdown = document.createElement('div');
            dropdown.classList.add('position-absolute', 'dropdown-menu', 'dropdown-menu-end', 'border-0', 'shadow', 'w-100', 'd-block');
            <?php foreach ($categories as $category) : ?>

                label = document.createElement('label');
                label.classList.add('dropdown-item', 'position-relative');
                label.id = "<?php echo $category['category_name'] ?>";

                radio = document.createElement('input');
                radio.classList.add('position-absolute', 'visually-hidden');
                radio.type = 'radio';
                radio.name = keyValue;
                radio.id = keyValue;
                radio.value = '<?php echo $category['id'] ?>';
                <?php if ($category['id'] == $product['category']) : ?>
                radio.checked = true;
                <?php endif; ?>
                radioP = document.createElement('span');
                radioP.innerHTML = '<?php echo $category['category_name'] ?>';
                radio.addEventListener('click', (e) => {
                    const radio = e.currentTarget;
                    finishEdit(item, id, keyValue, radio.value);
                });

                label.appendChild(radio);
                label.appendChild(radioP);

                dropdown.appendChild(label);

            <?php endforeach ?>

            input1.appendChild(dropdown);
        }

        input1.classList.add('w-100', 'border-0', 'bg-lion-orange', 'px-2');
        input1.name = keyValue;
        item.appendChild(input1);
        input1.focus();

        currentlyEditing = item;


        if (input1 instanceof HTMLInputElement ) {
            input1.addEventListener('keydown', (e) => {
               if (e.key === 'Enter') {
                   e.preventDefault();
                   finishEdit(item, id, keyValue, input1.value);
               }
               if (e.key === 'Escape') {
                   cancelEdit(item);
               }
            });
            input1.addEventListener('blur', () => {
                setTimeout(() => {
                    finishEdit(item, id, keyValue, input1.value);
                }, 0);
            });
        }
        else if (input1 instanceof HTMLDivElement) {
            input1.addEventListener('blur', () => {
                cancelEdit(item);
            });
        }
    }

    function finishEdit(item, id, keyValue, content) {
        const idName = item.id.split('_')[0];
        let catName = null;
        if (idName === 'productCat') {
            <?php foreach ($categories as $category) : ?>
            <?php if ($category['id'] === $product['category']) : ?>
            catName = "<?php echo $category['category_name'] ?>";
            <?php endif; ?>
            <?php endforeach ?>
        }


        if (content === item.dataset.originalValue) {
            item.innerHTML = content;
            currentlyEditing = null;
            return;
        }

        isSaving = true;
        item.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        const fetchUrl = (item.classList.contains('productField')) ? `/admin/products/update/${id}` : `/admin/spec/update/${id}`;

        fetch(fetchUrl, {
           method: "POST",
           headers: {
               'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                property: keyValue,
                value: content
            })
        })
            .then(res => res.json())
            .then(response => {
                if (response.success) {
                    if (idName === 'productCat') {
                        <?php foreach ($categories as $category) : ?>
                        if ( content === "<?php echo $category['id']; ?>") {
                            item.innerHTML = "<?php echo $category['category_name']; ?>";
                        }
                        <?php endforeach ?>
                    }
                    else {
                        item.innerHTML = content;
                    }
                }
                else {
                    alert('Update failed: ' + (response.message || 'Unknown error'));
                    item.innerHTML = item.dataset.originalValue;
                }
            })
            .catch(err => {
                console.error(err);
                alert('Network error');
                if (idName === 'productCat') {
                    item.innerHTML = catName;
                }
                else {
                    item.innerHTML = item.dataset.originalValue;
                }
                currentlyEditing = null;
            })
            .finally(() => {
                isSaving = false;
                currentlyEditing = null;
            });

        item.classList.remove('editing');
    }

    function cancelEdit(td) {
        const idSplit = td.id.split('_');
        if (idSplit[0] === 'productCat') {
            <?php foreach ($categories as $category) : ?>
                if (td.dataset.originalValue === '<?php echo $category['category_name'] ?>') {
                    td.innerHTML = '<?php echo $category['category_name'] ?>';
                }
            <?php endforeach ?>
        }
        else {
            td.innerHTML = td.dataset.originalValue;
        }
        currentlyEditing = null;
        td.classList.remove('editing');
    }

    document.addEventListener('click', (event) => {
        const editingTds = document.querySelectorAll('td.editing');
        editingTds.forEach(td => {
            if (td.contains(event.target)) return;
            cancelEdit(td);
        });

    })


*/
// Add a new spec form
document.getElementById('addNewSpec').addEventListener('click', formToggle, false);
document.getElementById('formClose').addEventListener('click', formToggle, false);
function formToggle() {
    document.getElementById('addNewForm').classList.toggle('d-none');
}
</script>
<script src="/js/inlineEdit.js"></script>
<script src="/js/deleteVerify.js"></script>
