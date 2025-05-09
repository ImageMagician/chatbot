<?php
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1><?php echo $product['product_name'] ?></h1>
            <table class="table table-striped">
                <thead>
                <tr>
                    <th class="w-25">Property</th>
                    <th class="w-75">Value</th>
                </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="noEdit">Category</td>
                        <?php foreach ($categories as $category) : ?>
                            <?php if ($category['id'] === $product['category']) : ?>
                               <td id="productCat_<?php echo $product['id'] ?>" class="productField" data-original-value="<?php echo $category['category_name'] ?>">
                                    <?php echo $category['category_name'] ?>
                                </td>
                            <?php endif; ?>
                        <?php endforeach ?>
                    </tr>
                    <tr>
                        <td class="noEdit">Product Link</td>
                        <td id="productLink_<?php echo $product['id'] ?>" class="productField" data-original-value="<?php echo $product['product_link'] ?>"><?php echo $product['product_link'] ?></td>
                    </tr>
                <?php foreach ($specs as $spec) : ?>
                    <tr>
                        <td class="specField" data-original-value="<?php echo $spec['spec_key'] ?>" id="specKey_<?php echo $spec['id'] ?>"><?php echo $spec['spec_key'] ?></td>
                        <td class="specField" data-original-value="<?php echo $spec['spec_value'] ?>" id="specValue_<?php echo $spec['id'] ?>"><?php echo $spec['spec_value'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const tds = document.querySelectorAll('td:not(.noEdit)');
    tds.forEach(td => {
       td.addEventListener('click', setEditForm, true);
    });

    let currentlyEditing = null;
    let isSaving = false;

    function setEditForm(e) {
        const item = e.currentTarget;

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

        /** @type {HTMLInputElement} */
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
        if (content === item.dataset.originalValue) {
            item.innerHTML = content;
            currentlyEditing = null;
            return;
        }

        isSaving = true;
        item.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        const fetchUrl = (item.classList.contains('productField')) ? `/admin/product/update/${id}` : `/admin/spec/update/${id}`;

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
                    item.innerHTML = content;
                }
                else {
                    alert('Update failed: ' + (response.message || 'Unknown error'));
                    item.innerHTML = item.dataset.originalValue;
                }
            })
            .catch(err => {
                console.error(err);
                alert('Network error');
                item.innerHTML = item.dataset.originalValue;
                currentlyEditing = null;
            })
            .finally(() => {
                isSaving = false;
                currentlyEditing = null;
            });
    }

    function cancelEdit(td) {
        td.innerHTML = td.dataset.originalValue;
        currentlyEditing = null;
    }

</script>
<style>
    td:not(.noEdit) {
        cursor:pointer;
    }

    .bg-lion-orange {
        background-color: #ffcf51;
    }
</style>