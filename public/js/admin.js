const newButtons = document.querySelectorAll('.new-button');

newButtons.forEach(button => {
    button.addEventListener('click', function() {
        createModal(this.id);
    });
});

const editSystemButtons = document.querySelectorAll('.editSystemMessage');

editSystemButtons.forEach(item => {
    item.addEventListener('click', ()=> {
        const split = item.id.split('_');
        const message = document.getElementById('systemMessage_' + split[1]).innerText;
        const message_id = split[1];
        createModal(split[0], message, message_id);
    });
});

const editCategories = document.querySelectorAll('.editCategory');

editCategories.forEach(item => {
    item.addEventListener('click', ()=> {
        const split = item.id.split('_');
        const message = document.getElementById('category_' + split[1]).innerText;
        const title = 'Edit Category';
        createModal(split[0], message, split[1]);
    });
});

// const editProducts = document.querySelectorAll('.editProduct');

// editProducts.forEach(item => {
//     item.addEventListener('click', ()=> {
//         const split = item.id.split("_");
//         const message = document.getElementById('productTitle_' + split[1]).innerText;
//         createModal(split[0], message, split[1]);
//     });
// });

const editSpecs = document.querySelectorAll('.editSpec');

editSpecs.forEach(spec => {
    spec.addEventListener('click', ()=> {
        const split = spec.id.split('_');
        const message_id = split[1] + '_' + split[2];
        const message = document.getElementById('spec_' + split[1] + '_' + split[2] + '_message').innerText;
        const title = 'Edit Product Specification';
        createModal(split[0], message_id, title, message);
    });
});

// MAIN MODAL CREATION
function createModal(buttonId, message = undefined, message_id = undefined) {
    const modal = document.createElement("div");
    modal.classList.add('modal');

    const modalForm = document.createElement('form');
    const modalHeader = document.createElement('h3');
    let formAction;
    let title;
    let inputField;
    let messageId;
    let select = document.createElement('select');
    let link = document.createElement('input');
    message = message ?? '';
    message_id = message_id ?? '';

    switch (buttonId) {
        case 'newSystemMessage' :
            formAction = '/admin/system_message/new';
            title = "Add System Message";
            break;
        case 'editSystemMessage' :
            formAction = '/admin/system_message/edit';
            title = "Edit System Message";
            break;
        case 'newCategory' :
            formAction = '/admin/category/new';
            title = "Add Category";
            break;
        case 'editCategory' :
            formAction = '/admin/category/edit';
            title = "Edit Category";
            break;
        case 'deleteCategory' :
            formAction = '/admin/category/delete';
            title = "Delete Category";
            break;
        case 'newProduct' :
            formAction = '/admin/product/new';
            title = 'Add Product';
            break;
        case 'editProduct' :
            formAction = '/admin/product/edit';
            title = 'Edit Product';
            break;
        case 'deleteProduct' :
            formAction = '/admin/product/delete';
            title = "Delete Product";
            break;

    }

    modalForm.setAttribute('method','POST');
    modalForm.setAttribute('action', formAction);
    modalHeader.innerText = title;

    // Create input field. textarea for messages, input for everything else
    if (buttonId === 'editSystemMessage' || buttonId === 'newSystemMessage') {
        inputField = document.createElement("textarea");
        inputField.classList.add('modal-textarea','block');
        inputField.innerHTML = message;
    }
    else {
        inputField = document.createElement("input");
        inputField.setAttribute('type', 'text');
        inputField.classList.add('w-100','block');
        inputField.setAttribute('value', message);
    }

    if (buttonId === 'newProduct' || buttonId === 'editProduct' ) {
        let link_value = '';

        inputField.setAttribute('name','product_name');

        // Loop through the already built object "category_list from the index.php page
        select.setAttribute('name','category');
        const firstOption = document.createElement('option');
        firstOption.key = '';
        firstOption.innerText = 'Please select...';
        select.appendChild(firstOption);
        Object.entries(category_list).forEach(([key, name]) => {
            let catExploded;
            const catSelected = document.getElementById('productCat_' + message_id);
            if (catSelected) {
                const tempExplode = catSelected.querySelector('span').id.split('_');
                catExploded = tempExplode[1] ?? 0;
            }
            const option = document.createElement('option');
            option.value = key;
            option.innerText = name;
            if (key === catExploded) {
               option.setAttribute('selected', 'selected');
            }
            select.appendChild(option);
        });

        // Create the product URL link field
        if (message_id) {
            link_value = document.getElementById('productLink_' + message_id).innerText;
        }
        link.setAttribute('name', 'product_link');
        link.setAttribute('value', link_value);
    }
    else {
        inputField.setAttribute('name','message');
    }


    if (message_id !== undefined) {
        messageId = document.createElement('input');
        messageId.setAttribute('type', 'hidden');
        messageId.setAttribute('name', 'message_id');
        messageId.setAttribute('value', message_id);
    }

    const csrf = document.createElement("input");
    csrf.setAttribute('type','hidden');
    csrf.setAttribute('name', 'csrf');
    csrf.setAttribute('value', '/*<?php echo $_SESSION["csrf"] ?>*/');

    const submitButton = document.createElement('button');
    submitButton.setAttribute('type', 'submit');
    submitButton.setAttribute('name', 'submit');
    submitButton.innerHTML = 'Submit';

    const overlay = document.createElement("div");
    overlay.classList.add('overlay');

    modalForm.appendChild(inputField);
    if (message_id) {
        modalForm.appendChild(messageId);
    }
    if (select) {
        modalForm.appendChild(select);
    }
    if (link.getAttribute('name') === 'product_link') {
        modalForm.appendChild(link);
    }
    modalForm.appendChild(csrf);
    modalForm.appendChild(submitButton);
    modal.appendChild(modalHeader);
    modal.appendChild(modalForm);

    document.body.appendChild(overlay);
    document.body.appendChild(modal);

    overlay.addEventListener('click', ()=> {
        modal.remove();
        overlay.remove();
    });
}