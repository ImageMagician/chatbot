const newButtons = document.querySelectorAll('.new-button');

newButtons.forEach(button => {
    button.addEventListener('click', function() {
        const split = this.id.split('_');
        const title = 'New ' + split[1].charAt(0).toUpperCase() + split[1].slice(1);
        createModal(this.id, null, title);
    });
});

const editSystemButtons = document.querySelectorAll('.editSystemMessage');

editSystemButtons.forEach(item => {
    item.addEventListener('click', ()=> {
        const split = item.id.split('_');
        const message = document.getElementById('systemMessage_' + split[1]).innerText;
        const title = "Edit Message";
        createModal(split[0], split[1], title, message);
    });
});

const editCategories = document.querySelectorAll('.editCategory');

editCategories.forEach(item => {
    item.addEventListener('click', ()=> {
        const split = item.id.split('_');
        const message = document.getElementById('category_' + split[1]).innerText;
        const title = 'Edit Category';
        createModal(split[0], split[1], title, message);
    });
});

const editProducts = document.querySelectorAll('.editProduct');

editProducts.forEach(item => {
    item.addEventListener('click', ()=> {
        const split = item.id.split("_");
        const message = document.getElementById('productTitle_' + split[1]).innerText;
        const title = 'Edit Product Title';
        createModal(split[0], split[1], title, message);
    });
});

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
function createModal(buttonId, messageId = null, title = '', message = '') {
    const modal = document.createElement("div");
    modal.classList.add('modal');

    const modalHeader = document.createElement('h3');
    if (title === '') {
        modalHeader.innerHTML = 'Add System Message';
    }
    else {
        modalHeader.innerHTML = title;
    }

    const modalForm = document.createElement('form');
    modalForm.setAttribute('id','systemMessageForm');
    modalForm.setAttribute('method','POST');
    modalForm.setAttribute('action','/admin/process.php');


    // Create input field. textarea for messages, input for everything else
    let inputField;

    if (buttonId === 'editSystemMessage') {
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
    inputField.setAttribute('name','message');

    const formType = document.createElement("input");
    formType.setAttribute('type','hidden');
    formType.setAttribute('name', 'form_type');
    formType.setAttribute('value', buttonId);

    const inputMessageId = document.createElement("input");
    inputMessageId.setAttribute('type','hidden');
    inputMessageId.setAttribute('name', 'message_id');
    inputMessageId.setAttribute('value', messageId);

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
    modalForm.appendChild(formType);
    modalForm.appendChild(inputMessageId);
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