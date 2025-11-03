<div class="container-fluid flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4 fs-6 text"><span class="text-muted fw-light">Brands /</span> List Brands</h4>

    <div class="d-flex justify-content-end align-items-center mb-3">
        <button class="btn btn-primary btn-add-brand"><i class="bx bx-plus"></i> Add Brand</button>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Brand Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php foreach ($brands as $index => $brand): ?>
                            <tr>
                                <td><?= $index + 1 ?>.</td>
                                <td><strong><?= htmlspecialchars($brand['brand_name']) ?></strong></td>
                                <td>
                                    <button class="btn btn-sm btn-secondary btn-edit-brand"
                                        data-brand_id="<?= $brand['id'] ?>"
                                        data-brand_name="<?= htmlspecialchars($brand['brand_name']) ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger btn-delete-brand"
                                        data-brand-id="<?= $brand['id'] ?>">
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

    <!-- Modal for adding/editing brand -->
    <div class="modal fade" id="brandModal" tabindex="-1" aria-labelledby="brandModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="brandModalLabel">Add Brand</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="brandForm" method="POST">
                        <input type="hidden" id="brandId" name="brandId">
                        <div class="mb-3">
                            <label for="brandName" class="form-label">Brand Name</label>
                            <input type="text" class="form-control" id="brandName" name="brandName" required>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary" id="btn-submit-brand">Save</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Brand Modal -->
    <div class="modal fade" id="deleteBrandModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Brand</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="deleteBrandForm">
                    <div class="modal-body">
                        <p>Are you sure you want to delete this brand?</p>
                        <input type="hidden" id="deleteBrandId" name="deleteBrandId">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">Delete</button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>