<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="<?= base_url('css/adminDash.css') ?>">


</head>

<body>

    <?php
    $totalProductsSold = $totalProductsSold ?? 0;
    $totalOrders = $totalOrders ?? 0;
    $totalClients = $totalClients ?? 0;
    $topClients = $topClients ?? [];
    ?>

    <div class="header">
        <h2>Admin Dashboard</h2>
    </div>

    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="<?= site_url('admin-Dashboard') ?>">Dashboard</a>
        <a href="<?= site_url('admin-Products') ?>">Products</a>
        <a href="<?= site_url('admin-Orders') ?>">Orders</a>
        <a href="<?= site_url('clients') ?>">Clients</a>
        <a href="<?= site_url('logout') ?>">Logout</a>
    </div>

    <div class="container">

        <div class="dashboard">

            <div class="box">
                <h3>Total Products Sold: <?= $totalProductsSold ?></h3>
            </div>

            <div class="box">
                <h3>Total Orders: <?= $totalOrders ?></h3>
            </div>

            <div class="box">
                <h3>Total Clients: <?= $totalClients ?></h3>
            </div>

        </div>

        <div class="table-container">

            <h2>Top 5 Clients</h2>

            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Product Name</th>
                    <th>Orders</th>
                    <th>Quantity</th>
                    <th>Sales</th>
                </tr>

                <?php foreach ($topClients as $client) { ?>
                    <tr>
                        <td><?= htmlspecialchars($client['full_name']) ?></td>
                        <td><?= htmlspecialchars($client['e_mail']) ?></td>
                        <td><?= htmlspecialchars($client['product_name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($client['orders']) ?></td>
                        <td><?= htmlspecialchars($client['quantity'] ?? 0) ?></td>
                        <td><?= htmlspecialchars($client['sales'] ?? 0) ?></td>
                    </tr>
                <?php } ?>
            </table>

        </div>

    </div>

</body>

</html>