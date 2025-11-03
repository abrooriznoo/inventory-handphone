<div class="container-fluid flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4 fs-6 text"><span class="text-muted fw-light">Products /</span> List Products</h4>

    <div class="d-flex justify-content-end align-items-center mb-3">
        <button class="btn btn-primary btn-add-product"><i class="bx bx-plus"></i> Add Product</button>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Table with hoverable rows -->
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Product Code</th>
                            <th>Product Thumbnail</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php foreach ($products as $index => $product): ?>
                            <tr>
                                <td><?= $index + 1 ?>.</td>
                                <td><span class="text-muted"><?= htmlspecialchars($product['product_code']) ?></span></td>
                                <td>
                                    <?php if ($product['product_photo']): ?>
                                        <img src="<?= htmlspecialchars($product['product_photo']) ?>" alt="Thumbnail"
                                            style="width: 150px; height: 150px; object-fit: contain; border-radius: 5px;">
                                    <?php else: ?>
                                        <span class="text-muted">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= htmlspecialchars($product['product_name']) ?></strong></td>
                                <td><span class="text-muted"><?= rupiah($product['product_price']) ?></span></td>
                                <td><span class="text-muted"><?= htmlspecialchars($product['product_qty']) ?></span></td>
                                <td><span class="text-muted"><?= htmlspecialchars($product['category_name']) ?></span></td>
                                <td><span class="text-muted"><?= htmlspecialchars($product['brand_name']) ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-secondary btn-edit-product"
                                        data-id="<?= $product['id'] ?>"
                                        data-product_code="<?= htmlspecialchars($product['product_code']) ?>"
                                        data-product_name="<?= htmlspecialchars($product['product_name']) ?>"
                                        data-price="<?= htmlspecialchars($product['product_price']) ?>"
                                        data-stock="<?= htmlspecialchars($product['product_qty']) ?>"
                                        data-category_id="<?= htmlspecialchars($product['category_id']) ?>"
                                        data-brand_id="<?= htmlspecialchars($product['brand_id']) ?>"
                                        data-product_photo="<?= htmlspecialchars($product['product_photo']) ?>">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger btn-delete-product"
                                        data-product-id="<?= $product['id'] ?>">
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

    <!--  Modal to add/edit product -->
    <div class="modal fade" id="modalProduct" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCenterTitle">Create Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post" id="form-modal-products" enctype="multipart/form-data">
                        <input type="hidden" id="action" name="action" value="create_products">
                        <input type="hidden" id="productId" name="productId">
                        <div class="mb-3">
                            <label for="product_code" class="form-label">Product Code</label>
                            <input type="text" id="product_code" name="product_code" class="form-control"
                                placeholder="Enter Product Code" value="<?= $generatePurchaseOrder ?>" required
                                readonly />
                        </div>
                        <div class="mb-3">
                            <label for="product_name" class="form-label">Product Name</label>
                            <input type="text" id="product_name" name="product_name" class="form-control"
                                placeholder="Enter Product Name" required />
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" id="price" name="price" class="form-control" placeholder="Enter Price"
                                required min="0" />
                        </div>
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" id="stock" name="stock" class="form-control" placeholder="Enter Stock"
                                required min="0" />
                        </div>
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select id="category_id" name="category_id" class="form-select" required>
                                <option value="" disabled selected>Select Category</option>
                                <?php
                                // Pastikan db() adalah fungsi yang valid untuk koneksi database
                                $categories = db()->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>">
                                        <?= htmlspecialchars($category['category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="brand_id" class="form-label">Brand</label>
                            <select id="brand_id" name="brand_id" class="form-select" required>
                                <option value="" disabled selected>Select Brand</option>
                                <?php
                                $brands = db()->query("SELECT * FROM brands")->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($brands as $brand): ?>
                                    <option value="<?= $brand['id'] ?>"><?= htmlspecialchars($brand['brand_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="product_photo" class="form-label">Product Photo</label>
                            <input type="file" id="product_photo" name="product_photo" class="form-control"
                                accept="image/*" />
                            <div id="photo-preview" class="d-flex justify-content-center mt-4">
                                <img id="existing-product-photo" src="" alt="No Image" class="img-thumbnail"
                                    style="max-height: 150px; display: none;" />
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="btn-submit">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDeleteProduct" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this product?</p>
                    <input type="hidden" id="delete_product_id" name="delete_product_id" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="btn-confirm-delete-product">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>