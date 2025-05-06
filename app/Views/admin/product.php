<?php
?>
<h1><?php echo $product['product_name'] ?></h1>
<?php echo $product['product_link'] ?>
<table>
    <thead>
    <tr>
        <th>Property</th>
        <th>Value</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($specs as $spec) : ?>
        <tr>
            <td data-original-value="<?php echo $spec['spec_key'] ?>" id="specKey_<?php echo $spec['id'] ?>"><?php echo $spec['spec_key'] ?></td>
            <td data-original-value="<?php echo $spec['spec_value'] ?>" id="specValue_<?php echo $spec['id'] ?>"><?php echo $spec['spec_value'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<script>
    const tds = document.querySelectorAll('td');
    tds.forEach(td => {
       td.addEventListener('click', setEditForm, true);
    });

    let currentlyEditing = null;

    function setEditForm(e) {
        const item = e.currentTarget;

        if (currentlyEditing && currentlyEditing !== item) {
            cancelEdit(currentlyEditing);
        }

        if (item.querySelector('input')) return;

        const tdContent = item.textContent.trim();
        item.dataset.originalValue = tdContent;

        // clear the td and insert the form
        item.innerHTML = '';

        const eSplit = item.id.split('_');
        const keyValue = eSplit[0];
        const id = eSplit[1];

        let keyValueValue;

        const form = document.createElement('form');
        form.setAttribute('action', '/admin/products/edit/' + id);
        form.setAttribute('method', 'POST');

        const input1 = document.createElement('input');
        if ( keyValue === 'specKey') {
            keyValueValue = 'spec_key';
        }
        else {
            keyValueValue = 'spec_value';
        }
        input1.setAttribute('name', keyValueValue);
        input1.setAttribute('value', tdContent);
        input1.autofocus = true;

        const input2 = document.createElement('input');
        input2.setAttribute('type', 'hidden');
        input2.setAttribute('name', 'id');
        input2.setAttribute('value', id);


        item.appendChild(input1);
        item.appendChild(input2);
        input1.focus();
        currentlyEditing = item;

        input1.addEventListener('blur', () => {
            finishEdit(item, id, keyValueValue, input1.value);
        });

        input1.addEventListener('keydown', (e) => {
           if (e.key === 'Enter') {
               e.preventDefault();
               finishEdit(item, id, keyValueValue, input1.value);
           }
           if (e.key === 'Escape') {
               cancelEdit(item);
           }
        });

    }

    function finishEdit(item, id, keyValue, content) {
        if (content === item.dataset.originalValue) {
            item.innerHTML = content;
            currentlyEditing = null;
            return;
        }

        fetch(`/admin/spec/update/${id}`, {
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
            });
    }

    function cancelEdit(td) {
        td.innerHTML = td.dataset.originalValue;
        currentlyEditing = null;
    }

</script>
<style>
    td {
        cursor:pointer;
    }
</style>