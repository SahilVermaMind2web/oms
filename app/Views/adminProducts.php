<!DOCTYPE html>
<html>

<head>
    <title>Admin Products Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('css/adminProducts.css') ?>">
    <script src="<?= base_url('validations.js') ?>"></script>
</head>

<body>

    <div class="header">
        <h2>Admin Dashboard - Products</h2>
    </div>

    <div class="navbar">
        <a href="<?= site_url('admin-Dashboard') ?>">Dashboard</a>
        <a href="<?= site_url('admin-Products') ?>">Products</a>
        <a href="<?= site_url('admin-Orders') ?>">Orders</a>
        <a href="<?= site_url('clients') ?>">Clients</a>
        <a href="<?= site_url('logout') ?>">Logout</a>
    </div>

    <div class="container">

        <div class="top-section">
            <h2>Products List</h2>

            <button type="button" class="add-btn" onclick="addProductModal()">
                + Add Product
            </button>

            <!-- Add Product Modal -->
            <div id="addProductModal" class="modal">
                <div class="modal-content">

                    <span class="close" onclick="closeProductModal()">&times;</span>

                    <h2>Add New Product</h2>

                    <form method="POST" action="<?= site_url('add-Products') ?>">

                        <label>Product Name:</label>
                        <input type="text" name="product_name" required>

                        <label>Product Image:</label>
                        <input type="text" name="images_of_products">

                        <label>Client:</label>
                        <select name="account_details_id" required>
                            <option value="">Select Client</option>

                            <?php foreach (($clients ?? []) as $client) { ?>
                                <option value="<?= $client['id'] ?>">
                                    <?= esc($client['full_name']) ?>
                                </option>
                            <?php } ?>
                        </select>

                        <label>Category:</label>
                        <select name="category_id" required>
                            <option value="">Select Category</option>

                            <?php foreach (($categories ?? []) as $category) { ?>
                                <option value="<?= $category['id'] ?>">
                                    <?= esc($category['category_name']) ?>
                                </option>
                            <?php } ?>
                        </select>

                        <label>Stock Quantity:</label>
                        <input type="number" name="stock_quantity" required>

                        <label>Price:</label>
                        <input type="number" name="price" step="0.01" required>

                        <button type="submit" class="add-btn">
                            Add Product
                        </button>

                    </form>
                </div>
            </div>
        </div>

        <!-- Search and Filters -->
        <form method="GET" action="<?= site_url('admin-Products') ?>" class="filter-section">

            <input type="search" name="search"
                placeholder="Enter Product name..."
                value="<?= esc($search ?? '') ?>">

            <!-- Client Dropdown -->
            <select name="client_id">
                <option value="">All Clients</option>

                <?php foreach (($clients ?? []) as $client) { ?>
                    <option value="<?= $client['id'] ?>"
                        <?= (($clientId ?? '') == $client['id']) ? 'selected' : '' ?>>
                        <?= esc($client['full_name']) ?>
                    </option>
                <?php } ?>
            </select>

            <!-- Category Dropdown -->
            <select name="category_id">
                <option value="">All Categories</option>

                <?php foreach (($categories ?? []) as $category) { ?>
                    <option value="<?= $category['id'] ?>"
                        <?= (($categoryId ?? '') == $category['id']) ? 'selected' : '' ?>>
                        <?= esc($category['category_name']) ?>
                    </option>
                <?php } ?>
            </select>

            <!-- Status Dropdown -->
            <select name="status">
                <option value="">All Status</option>
                <option value="1" <?= (($status ?? '') === '0') ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= (($status ?? '') === '1') ? 'selected' : '' ?>>Inactive</option>
            </select>
            </select>

            <button type="submit" class="add-btn">Search</button>

            <a href="<?= site_url('admin-Products') ?>" class="reset-btn">Reset</a>

        </form>

        <!-- Products Table -->
        <div class="table-container">

            <table border="1">
                <tr>
                    <th>Product Name</th>
                    <th>Image</th>
                    <th>Full Name</th>
                    <th>Stock Quantity</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php if (!empty($products)) { ?>

                    <?php foreach ($products as $row) { ?>

                        <tr>
                            <td><?= esc($row['product_name'] ?? '') ?></td>
                            <td><?= esc($row['images_of_products'] ?? '') ?></td>
                            <td><?= esc($row['full_name'] ?? '') ?></td>
                            <td><?= esc($row['stock_quantity'] ?? '') ?></td>
                            <td>₹<?= esc($row['price'] ?? '') ?></td>

                            <td>
                                <?php if (($row['status'] ?? 1) == 0) { ?>
                                    <span class="active">Active</span>
                                <?php } else { ?>
                                    <span class="inactive">Inactive</span>
                                <?php } ?>
                            </td>
                            </td>

                            <td>
                                <button type="button" class="btn-edit"
                                    onclick="editProductModal(<?= $row['id'] ?>)">
                                    Edit
                                </button>
                                <a href="<?= base_url('delete/' . $row['id']) ?>"
                                    class="btn-delete"
                                    onclick="return confirm('Are you sure you want to delete this Record?')">Delete </a>
                            </td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="7" style="text-align:center;">No Record Found</td>
                    </tr>

                <?php } ?>
                <!-- Edit Product Modal -->
                <div id="editProductModal" class="modal">

                    <div class="modal-content">

                        <span class="close" onclick="closeEditProductModal()">&times;</span>

                        <h2>Edit Product</h2>

                        <form method="POST" action="<?= site_url('update-Products') ?>">

                            <input type="hidden" name="id" id="edit_id">

                            <label>Product Name:</label>
                            <input type="text" name="product_name" id="edit_product_name" required>

                            <label>Product Image:</label>
                            <input type="text" name="images_of_products" id="edit_image">

                            <label>Client:</label>
                            <select name="account_details_id" id="edit_client" required>

                                <option value="">Select Client</option>

                                <?php foreach (($clients ?? []) as $client) { ?>
                                    <option value="<?= $client['id'] ?>">
                                        <?= esc($client['full_name']) ?>
                                    </option>
                                <?php } ?>

                            </select>

                            <label>Category:</label>
                            <select name="category_id" id="edit_category" required>

                                <option value="">Select Category</option>

                                <?php foreach (($categories ?? []) as $category) { ?>
                                    <option value="<?= $category['id'] ?>">
                                        <?= esc($category['category_name']) ?>
                                    </option>
                                <?php } ?>

                            </select>

                            <label>Stock Quantity:</label>
                            <input type="number" name="stock_quantity" id="edit_stock" required>

                            <label>Price:</label>
                            <input type="number" name="price" id="edit_price" step="0.01" required>

                            <button type="submit" class="add-btn">Update Product</button>

                        </form>

                    </div>
                </div>
            </table>
        </div>

        <?php
        $currentPage = (int) ($currentPage ?? 1);
        $totalPages = (int) ($totalPages ?? 0);
        $search = $search ?? '';
        $clientId = $clientId ?? '';
        $categoryId = $categoryId ?? '';
        $status = $status ?? '';
        ?>
    </div>

    <!-- Pagination -->
    <div class="pagination">

        <!-- Prev button -->
        <?php if ($currentPage <= 1) { ?>

            <a href="#" class="disable">Prev</a>

        <?php } else { ?>

            <a href="?page=<?= $currentPage - 1; ?>&search=<?= urlencode($search); ?>&client_id=<?= $clientId; ?>&category_id=<?= $categoryId; ?>&status=<?= $status; ?>">
                Prev
            </a>

        <?php } ?>


        <!-- Page numbers -->
        <?php
        for ($i = $currentPage - 1; $i <= $currentPage + 1; $i++) {

            if ($i >= 1 && $i <= $totalPages) {
        ?>

                <a href="?page=<?= $i; ?>&search=<?= urlencode($search); ?>&client_id=<?= $clientId; ?>&category_id=<?= $categoryId; ?>&status=<?= $status; ?>"
                    class="<?= ($i == $currentPage) ? 'active' : ''; ?>">

                    <?= $i; ?>

                </a>

        <?php
            }
        }
        ?>

        <!-- Next button -->
        <?php if ($currentPage >= $totalPages || $totalPages == 0) { ?>

            <a href="#" class="disable">Next</a>

        <?php } else { ?>

            <a href="?page=<?= $currentPage + 1; ?>&search=<?= urlencode($search); ?>&client_id=<?= $clientId; ?>&category_id=<?= $categoryId; ?>&status=<?= $status; ?>">
                Next
            </a>

        <?php } ?>

    </div>

    </div>
    </div>

</body>

</html>