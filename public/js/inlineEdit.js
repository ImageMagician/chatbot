let currentlyEditing = null;
let isSaving = false;

document.querySelectorAll('.editable').forEach(cell => {
    cell.addEventListener('click', () => {
        startEdit(cell);
    });
});

function startEdit(cell) {
    if (isSaving || cell.querySelector('input, select')) return;

    if (currentlyEditing && currentlyEditing !== cell) {
        cancelEdit(currentlyEditing);
    }

    currentlyEditing = cell;
    const tdContent = cell.textContent.trim();
    const [dbTable, dbColumn, id] = cell.id.split('-');

    cell.dataset.originalValue = tdContent;
    cell.classList.add('editing');
    cell.innerHTML = '';

    if (dbTable === 'products' && dbColumn === 'category') {
        const select = document.createElement('select');
        select.className = 'w-100 border-0 bg-lion-orange px-2';
        cell.appendChild(select);

        fetch('/api/fetch-categories')
            .then(res => res.json())
            .then(data => {
                data.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.id;
                    option.textContent = category.category_name;
                    if (category.category_name === tdContent) {
                        option.selected = true;
                    }
                    select.appendChild(option);
                });

                requestAnimationFrame(() => select.focus());

                select.addEventListener('change', () => {
                    finishEdit(cell, id, dbTable, dbColumn, select.value, select.selectedOptions[0].textContent);
                });

                select.addEventListener('blur', () => {
                    setTimeout(() => {
                        finishEdit(cell, id, dbTable, dbColumn, select.value, select.selectedOptions[0].textContent);
                    }, 200);
                });
            })
            .catch(err => {
                console.error('Error loading categories:', err);
                cancelEdit(cell);
            });

        return;
    }

    const input = document.createElement('input');
    input.value = tdContent;
    input.name = dbColumn;
    input.className = 'w-100 border-0 bg-lion-orange px-2';
    cell.appendChild(input);

    requestAnimationFrame(() => input.focus());

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            finishEdit(cell, id, dbTable, dbColumn, input.value);
        } else if (e.key === 'Escape') {
            cancelEdit(cell);
        }
    });

    input.addEventListener('blur', () => {
        setTimeout(() => {
            finishEdit(cell, id, dbTable, dbColumn, input.value);
        }, 0);
    });
}

function finishEdit(cell, id, dbTable, dbColumn, newValue, displayText = null) {
    const original = cell.dataset.originalValue;
    const url = `/admin/${dbTable}/update/${id}`;

    const finalDisplay = displayText || newValue;

    if (finalDisplay === original) {
        cell.innerHTML = finalDisplay;
        cell.classList.remove('editing');
        currentlyEditing = null;
        return;
    }

    isSaving = true;
    cell.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    fetch(url, {
        method: "POST",
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ property: dbColumn, value: newValue })
    })
        .then(res => res.json())
        .then(data => {
            cell.innerHTML = data.success ? finalDisplay : original;
            if (!data.success) alert('Update failed: ' + (data.message || 'Unknown error'));
        })
        .catch(err => {
            console.error(err);
            alert('Network error: ' + err.message);
            cell.innerHTML = original;
        })
        .finally(() => {
            isSaving = false;
            cell.classList.remove('editing');
            currentlyEditing = null;
        });
}

function cancelEdit(cell) {
    cell.innerHTML = cell.dataset.originalValue;
    cell.classList.remove('editing');
    currentlyEditing = null;
}

document.addEventListener('click', (e) => {
    if (
        currentlyEditing &&
        !currentlyEditing.contains(e.target)
    ) {
        cancelEdit(currentlyEditing);
    }
});
