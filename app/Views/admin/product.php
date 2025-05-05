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
            <td id="specKey_<?php echo $spec['id'] ?>"><?php echo $spec['spec_key'] ?></td>
            <td id="specValue_<?php echo $spec['id'] ?>"><?php echo $spec['spec_value'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<script>
    const tds = document.querySelectorAll('td');
    tds.forEach(td => {
       td.addEventListener('click', setEditForm, true);
       td.addEventListener('focusout', voidEditItem, true);
    });

    let tdContent = null;

    function setEditForm(e) {
        const item = e.currentTarget;

        const eSplit = item.id.split('_');
        const keyValue = eSplit[0];
        const id = eSplit[1];

        let keyValueValue;

        tdContent = item.innerText;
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

        const input2 = document.createElement('input');
        input2.setAttribute('type', 'hidden');
        input2.setAttribute('name', 'id');
        input2.setAttribute('value', id);

        const submit = document.createElement('button');
        submit.setAttribute('type', 'submit');
        submit.setAttribute('id', 'submitBtn');
        submit.innerHTML = 'Submit';

        form.appendChild(input1);
        form.appendChild(input2);
        form.appendChild(submit);

        item.innerText = '';
        item.appendChild(form);
    }

    function voidEditItem(e) {
        console.log('blur');
        const item = e.currentTarget;
        item.innerHTML = tdContent;
    }
</script>
<style>
    td {
        cursor:pointer;
    }
</style>