<?php

?>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3">Users</h1>
                <?php if ( $_SESSION['user']['super_admin'] ) : ?>
                <button id="addNewUser" class="btn btn-primary">Add User</button>
                <?php endif; ?>
            </div>
            <div id="newUserForm" class="d-none mb-4">
                <form action="/admin/users/new" method="post" class="border p-3">
                    <div class="row">
                        <div class="col-sm-6 form-group mb-3">
                            <label class="mb-2" for="first_name">First Name</label>
                            <input type="text" id="first_name" name="firstName" class="form-control">
                        </div>
                        <div class="col-sm-6 form-group mb-3">
                            <label class="mb-2" for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="lastName" class="form-control">
                        </div>
                    </div>
                    <p class="form-group">
                        <label class="mb-2" for="email">Email</label>
                        <input type="text" id="email" name="email" class="form-control">
                    </p>
                    <div class="form-group">
                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                        <button type="submit" name="submit" class="btn btn-primary me-2">Submit</button>
                        <button type="button" id="closeNewUserForm" class="btn btn-secondary">Cancel</button>
                    </div>
                </form>
            </div>
            <?php if (!empty($users)): ?>
            <table class="table table-striped">
                <?php foreach ($users as $user) : ?>
                <tr>
                    <td>
                        <?php if ($_SESSION['user']['id'] !== $user['id'] && $_SESSION['user']['super_admin']) : ?>
                        <form class="formUserDelete" action="/admin/users/delete" method="post">
                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                            <button type="submit" class="btn btn-secondary btn-square btn-small local-delete" aria-label="Delete user with the email of <?= $user['email'] ?>"></button>
                        </form>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php echo $user['first_name'] ?>
                    </td>
                    <td>
                        <?php echo $user['last_name'] ?>
                    </td>
                    <td>
                        <?php echo $user['email'] ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php else : ?>
                No users in system.
            <?php endif; ?>
        </div>
    </div>

<script>
    document.getElementById('addNewUser').addEventListener('click', newUserFormDisplay);
    document.getElementById('closeNewUserForm').addEventListener('click', newUserFormDisplay);

    function newUserFormDisplay() {
        document.getElementById('newUserForm').classList.toggle('d-none');
    }

    const allForms = document.querySelectorAll('form.formUserDelete');

    allForms.forEach(form => {
        form.addEventListener('submit', confirmDeletion);
    });

    function confirmDeletion(event) {
        const confirmed = confirm('Are you sure you want to delete this user?');
        if (!confirmed) {
            event.preventDefault(); // cancel the form submission
        }
    }
</script>