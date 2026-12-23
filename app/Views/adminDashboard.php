<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
        }

        .header {
            background-color: #24566b;
            color: white;
            padding: 20px 30px;
        }

        /* Navigation Bar */
        .navbar {
            background-color: #193e50;
            padding: 15px 30px;
            display: flex;
            gap: 30px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            padding: 8px 12px;
            border-radius: 5px;
        }

        .navbar a:hover {
            background-color: #36758e;
        }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        .dashboard {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .box {
            background-color: white;
            padding: 25px;
            flex: 1;
            border-radius: 8px;
            box-shadow: 0 2px 8px #ddd;
        }

        .box h3 {
            color: #64748b;
        }

        .box h1 {
            color: #24566b;
            font-size: 30px;
        }

        .table-container {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #24566b;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
        }

        .active {
            color: green;
        }

        .inactive {
            color: red;
        }

        @media(max-width: 768px) {
            .dashboard {
                flex-direction: column;
            }

            .navbar {
                flex-wrap: wrap;
                gap: 10px;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 800px;
            }
        }
    </style>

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
        <a href="<?= site_url('adminDashboard') ?>">Dashboard</a>
        <a href="<?= site_url('clients') ?>">Clients</a>
        <a href="<?= site_url('products') ?>">Products</a>
        <a href="<?= site_url('orders') ?>">Orders</a>
        <a href="<?= site_url('logout') ?>">Logout</a>
    </div>

    <div class="container">

        <div class="dashboard">

            <div class="box">
                <h3>Total Products Sold</h3>
                <h1><?= $totalProductsSold ?></h1>
            </div>

            <div class="box">
                <h3>Total Orders</h3>
                <h1><?= $totalOrders ?></h1>
            </div>

            <div class="box">
                <h3>Total Clients</h3>
                <h1><?= $totalClients ?></h1>
            </div>

        </div>

        <div class="table-container">

            <h2>Top 5 Clients</h2>

            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Orders</th>
                    <th>Quantity</th>
                    <th>Sales</th>
                </tr>

                <?php foreach ($topClients as $customer) { ?>
                    <tr>
                        <td><?= esc($customer['full_name']) ?></td>
                        <td><?= esc($customer['e_mail']) ?></td>
                        <td><?= $customer['orders'] ?></td>
                        <td><?= $customer['quantity'] ?></td>
                        <td><?= $customer['sales'] ?></td>
                    </tr>
                <?php } ?>

            </table>

        </div>

    </div>

</body>

</html>