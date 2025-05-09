// Item delete
const deleteButtons = document.querySelectorAll('.deleteButton');
deleteButtons.forEach(button => {
    button.addEventListener('submit', function(e) {
        const confirmed = confirm('Are you sure you want to delete this item?');
        if (!confirmed) {
            e.preventDefault();
        }
    });
});