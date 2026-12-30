<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard - Orders</title>
    <link rel="stylesheet" href="<?= base_url('css/adminOrders.css') ?>">
</head>

<body>

    <div class="header">
        <h2>Admin Dashboard - Orders</h2>
    </div>

    <div class="navbar">
        <a href="<?= site_url('admin-Dashboard') ?>">Dashboard</a>
        <a href="<?= site_url('admin-Products') ?>">Products</a>
        <a href="<?= site_url('admin-Orders') ?>">Orders</a>
        <a href="<?= site_url('clients') ?>">Clients</a>
        <a href="<?= site_url('logout') ?>">Logout</a>
    </div>


    <div class="container">

        <h2>Orders List</h2>

        <!-- Search Bar -->
        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Search Orders...">
                <button type="submit">Search</button>
            </form>
        </div>

        <!-- Orders Table -->
        <div class="table-container">
            <table>

                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Client</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Customer Name</th>
                        <th>Customer Address</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- Order data will be displayed here -->

                </tbody>

            </table>
        </div>

    </div>

</body>

</html>