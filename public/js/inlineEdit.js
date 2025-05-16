const editable = document.querySelectorAll('.editable');
editable.forEach(item => {
    item.addEventListener('click', setEditForm, true);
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

    const eSplit = item.id.split('-');
    const dbTable = eSplit[0];
    const dbColumn = eSplit[1];
    const id = eSplit[2];
    let input1;
    let timeOutTime = 0;

    // Need a drop-down of existing categories instead of inline-edit here
    if (dbTable === 'products' && dbColumn === 'category') {
        input1 = document.createElement('select');
        input1.id = 'categoryDropDown';

        fetch('/api/fetch-categories')
            .then(response => response.json())
            .then(data => {
                data.forEach((item) => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.category_name;
                    if ( item.category_name === tdContent) {
                        option.setAttribute('selected', 'selected');
                    }
                    input1.appendChild(option);
                })
            })
            .catch(error => console.error('Error fetching categories: ', error));
    }
    else {
        input1 = document.createElement('input');

        input1.value = tdContent;
        input1.name = dbColumn;
    }

    input1.classList.add('w-100', 'border-0', 'bg-lion-orange', 'px-2');
    item.appendChild(input1);
    input1.focus();

    currentlyEditing = item;

    // Set Event Listeners
    if (input1 instanceof HTMLSelectElement) {
        timeOutTime = 1000;

        input1.addEventListener('change', () => {
            console.log('select->change');
            finishEdit(item, id, dbTable, dbColumn, input1.value);
        });
    }
    else {
        input1.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                console.log('enter');
                e.preventDefault();
                finishEdit(item, id, dbTable, dbColumn, input1.value);
            }
            if (e.key === 'Escape') {
                console.log('escape');
                cancelEdit(item);
            }
        });
    }

    input1.addEventListener('blur', () => {
        setTimeout(() => {
            console.log('blur');
            finishEdit(item, id, dbTable, dbColumn, input1.value);
        }, timeOutTime);
    });
}

function finishEdit(item, id, dbTable, dbColumn, content) {
    const fetchUrl = `/admin/${dbTable}/update/${id}`;

    if (content === item.dataset.originalValue) {
        item.innerHTML = content;
        currentlyEditing = null;
        return;
    }

    isSaving = true;
    item.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    fetch(fetchUrl, {
        method: "POST",
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            property: dbColumn,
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
            console.error(err.stack);
            alert('Network error: ' + err.message);
            item.innerHTML = item.dataset.originalValue;
            currentlyEditing = null;
        })
        .finally(() => {
            isSaving = false;
            currentlyEditing = null;
        });

    item.classList.remove('editing');
}

function cancelEdit(item) {
    item.innerHTML = item.dataset.originalValue;

    currentlyEditing = null;
    item.classList.remove('editing');
}

document.addEventListener('click', (event) => {
    const editingItems = document.querySelectorAll('.editing');
    editingItems.forEach(item => {
        if (item.contains(event.target)) return;
        cancelEdit(item);
    });
})