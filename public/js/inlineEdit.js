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

    const eSplit = item.id.split('-');
    const dbTable = eSplit[0];
    const dbColumn = eSplit[1];
    const id = eSplit[2]

    console.log(dbTable, dbColumn, id);

    /** @type {HTMLInputElement} */
    const input1 = document.createElement('input');

    input1.value = tdContent;
    input1.classList.add('w-100', 'border-0', 'bg-lion-orange', 'px-2');
    input1.name = dbColumn;
    item.appendChild(input1);
    input1.focus();

    currentlyEditing = item;

    input1.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            finishEdit(item, id, dbTable, dbColumn, input1.value);
        }
        if (e.key === 'Escape') {
            cancelEdit(item);
        }
    });
    input1.addEventListener('blur', () => {
        setTimeout(() => {
            finishEdit(item, id, dbTable, dbColumn, input1.value);
        }, 0);
    });
}

function finishEdit(item, id, dbTable, dbColumn, content) {
    const fetchUrl = `/admin/${dbTable}/update/${id}`;

    console.log(item, id, dbTable, dbColumn, content);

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

function cancelEdit(td) {
    td.innerHTML = td.dataset.originalValue;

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