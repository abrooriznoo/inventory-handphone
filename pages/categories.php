<div class="container-fluid flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4 fs-6 text"><span class="text-muted fw-light">Categories /</span> List Categories</h4>

    <div class="d-flex justify-content-end align-items-center mb-3">
        <button class="btn btn-primary btn-add-user"><i class="bx bx-plus"></i> Add Category</button>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Table with hoverable rows -->
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Category Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php foreach ($categories as $index => $category): ?>
                            <tr>
                                <td><?= $index + 1 ?>.</td>
                                <td><strong><?= htmlspecialchars($category['category_name']) ?></strong></td>
                                <td>
                                    <button class="btn btn-sm btn-secondary btn-edit-category"
                                        data-id="<?= $category['id'] ?>"
                                        data-category_name="<?= htmlspecialchars($category['category_name']) ?>"
                                        data-category_id="<?= htmlspecialchars($category['id']) ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger btn-delete-category"
                                        data-category-id="<?= $category['id'] ?>">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal for adding/editing category -->
    <div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="categoryModalLabel">Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="categoryForm" method="POST">
                        <input type="hidden" id="categoryId" name="categoryId">
                        <div class="mb-3">
                            <label for="categoryName" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="categoryName" name="categoryName" required>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary" id="btn-submit">Save</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Category Modal -->
    <!-- <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteCategoryModalLabel">Delete Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this category?</p>
                    <form id="deleteCategoryForm">
                        <input type="hidden" id="deleteCategoryId" name="deleteCategoryId">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div> -->

    <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDeleteTitle">Delete Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="deleteCategoryForm">
                    <div class="modal-body">
                        <p>Are you sure you want to delete this category?</p>
                        <input type="hidden" id="deleteCategoryId" name="deleteCategoryId">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger" id="btn-confirm-delete">Delete</button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>