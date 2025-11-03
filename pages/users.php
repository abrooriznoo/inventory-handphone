<div class="container-fluid flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4 fs-6 text"><span class="text-muted fw-light">Users /</span> List Users</h4>

    <div class="d-flex justify-content-end align-items-center mb-3">
        <button class="btn btn-primary btn-add-user"><i class="bx bx-plus"></i> Add User</button>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Table with hoverable rows -->
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php foreach ($result as $index => $user): ?>
                            <tr>
                                <td><?= $index + 1 ?>.</td>
                                <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                                <td><span class="text-muted"><?= htmlspecialchars($user['email']) ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-secondary btn-edit-user" data-id="<?= $user['id'] ?>"
                                        data-username="<?= htmlspecialchars($user['username']) ?>"
                                        data-email="<?= htmlspecialchars($user['email']) ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger btn-delete-user" data-user-id="<?= $user['id'] ?>">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!--/ Table with hoverable rows -->
        </div>
    </div>

    <!-- <div class="modal fade" id="modalAddUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCenterTitle">Create User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post" id="form-modal-users">
                        <div class=" mb-3">
                            <label for="nameWithTitle" class="form-label">Name</label>
                            <input type="text" id="username" name="username" class="form-control"
                                placeholder="Enter Name" />
                        </div>
                        <div class=" mb-3">
                            <label for="nameWithTitle" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                placeholder="xxxx@gmail.com" />
                        </div>
                        <div class="row g-2">
                            <div class="col mb-0">
                                <label for="emailWithTitle" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control"
                                    placeholder="Enter Password" />
                            </div>
                            <div class="col mb-0">
                                <label for="dobWithTitle" class="form-label">Re-Password</label>
                                <input type="password" id="verify-password" name="verify-password" class="form-control"
                                    placeholder="Enter Re-Password" />
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                Close
                            </button>
                        </div>
                    </form>

                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div> -->

    <div class="modal fade" id="modalUserForm" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-user" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFormTitle">User Form</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="user_id">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" id="username" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <div class="row g-2">
                            <div class="col mb-0">
                                <label class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control"
                                    placeholder="Input password">
                            </div>
                            <div class="col mb-0">
                                <label class="form-label">Re-Password</label>
                                <input type="password" id="verify-password" name="verify-password" class="form-control"
                                    placeholder="Re-write your password">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDeleteUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDeleteTitle">Delete User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this user?</p>
                    <input type="hidden" id="delete_user_id" name="user-id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="btn-confirm-delete">Delete</button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>