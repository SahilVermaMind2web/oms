<!DOCTYPE html>
<html>

<head>
    <title>Admin Products Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('css/adminProducts.css') ?>">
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

            <a href="<?= site_url('add-Products') ?>" class="add-btn">
                + Add Product
            </a>

        </div>

        <!-- Search and Filters -->
        <form method="GET" action="<?= site_url('admin-Products') ?>" class="filter-section">

            <input type="search" name="search" class="search" placeholder="Search products..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

            <!-- Client Dropdown -->
            <?php $clients = $clients ?? []; ?>

            <select name="client_id">

                <option value="">All Clients</option>

                <?php foreach ($clients as $client) { ?>

                    <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['full_name']) ?></option>

                <?php } ?>

            </select>

            <select name="category_id">

                <option value="">All Categories</option>

                <?php foreach (($categories ?? []) as $category) { ?><option value="<?= $category['id'] ?>"><?= $category['category_name'] ?></option>
                <?php } ?>

            </select>

            <!-- Status Dropdown -->
            <?php $status = $status ?? []; ?>

            <select name="status">
                <option value="">All Status</option>

                <option value="0" <?= ($status === '0') ? 'selected' : '' ?>>Active</option>

                <option value="1" <?= ($status === '1') ? 'selected' : '' ?>>Inactive</option>
            </select>

            <button type="submit" class="add-btn">Search</button>

            <a href="<?= site_url('admin-Products') ?>" class="reset-btn">Reset</a>

        </form>

        <?php $products = $products ?? []; ?>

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

                <?php foreach ($products as $row) { ?>

                    <tr>

                        <td><?= htmlspecialchars($row['product_name']) ?></td>

                        <td><?= htmlspecialchars($row['images_of_products']) ?></td>

                        <td><?= htmlspecialchars($row['full_name']) ?></td>

                        <td><?= htmlspecialchars($row['stock_quantity']) ?></td>

                        <td><?= htmlspecialchars($row['price']) ?></td>

                        <td>
                            <?php if ($row['is_deleted'] == 0) { ?>
                                <span class="active">Active</span>
                            <?php } else { ?>
                                <span class="inactive">Inactive</span>
                            <?php } ?>
                        </td>

                        <td>
                            <a href="<?= base_url('edit/' . $row['id']) ?>" class="btn-edit">
                                Edit
                            </a>

                            <a href="<?= base_url('delete/' . $row['id']) ?>" class="btn-delete">
                                Delete
                            </a>
                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</body>

</html>