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
        <a href="<?= site_url('Clients') ?>">Clients</a>
        <a href="<?= site_url('orders') ?>">Orders</a>
        <a href="<?= site_url('logout') ?>">Logout</a>
    </div>

    <div class="container">

        <div class="top-section">
            <h2>Products List</h2>

            <button type="button" class="add-btn" onclick="openModal()">
                + Add Product
            </button>

            <!-- Add Product Modal -->
            <div id="productModal" class="modal">
                <div class="modal-content">

                    <span class="close" onclick="closeModal()">&times;</span>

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
                                    <?= htmlspecialchars($client['full_name']) ?>
                                </option>
                            <?php } ?>
                        </select>

                        <label>Category:</label>
                        <select name="category_id" required>
                            <option value="">Select Category</option>

                            <?php foreach (($categories ?? []) as $category) { ?>
                                <option value="<?= $category['id'] ?>">
                                    <?= htmlspecialchars($category['category_name']) ?>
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
                value="<?= htmlspecialchars($search ?? '') ?>">

            <!-- Client Dropdown -->
            <select name="client_id">
                <option value="">All Clients</option>

                <?php foreach (($clients ?? []) as $client) { ?>
                    <option value="<?= $client['id'] ?>"
                        <?= (($clientId ?? '') == $client['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($client['full_name']) ?>
                    </option>
                <?php } ?>
            </select>

            <!-- Category Dropdown -->
            <select name="category_id">
                <option value="">All Categories</option>

                <?php foreach (($categories ?? []) as $category) { ?>
                    <option value="<?= $category['id'] ?>"
                        <?= (($categoryId ?? '') == $category['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>
                <?php } ?>
            </select>

            <!-- Status Dropdown -->
            <select name="status">
                <option value="">All Status</option>
                <option value="0" <?= (($status ?? '') === '0') ? 'selected' : '' ?>>Active</option>
                <option value="1" <?= (($status ?? '') === '1') ? 'selected' : '' ?>>Inactive</option>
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
                            <td><?= htmlspecialchars($row['product_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['images_of_products'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['full_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['stock_quantity'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['price'] ?? '') ?></td>

                            <td>
                                <?php if (($row['is_deleted'] ?? 0) == 0) { ?>
                                    <span class="active">Active</span>
                                <?php } else { ?>
                                    <span class="inactive">Inactive</span>
                                <?php } ?>
                            </td>

                            <td>
                                <a href="<?= site_url('edit/' . $row['id']) ?>" class="btn-edit">Edit</a>
                                <a href="<?= site_url('delete/' . $row['id']) ?>" class="btn-delete">Delete</a>
                            </td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="7" style="text-align:center;">No Record Found</td>
                    </tr>

                <?php } ?>

            </table>
        </div>

    </div>

</body>

</html>