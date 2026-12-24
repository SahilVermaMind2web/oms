<!DOCTYPE html>
<html>

<head>
    <title>Admin Products Dashboard</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
        }

        .header {
            background-color: #24566b;
            color: white;
            padding: 20px 30px;
        }

        .container {
            width: 94%;
            margin: 30px auto;
        }

        .top-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search {
            padding: 11px;
            width: 280px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .add-btn {
            background-color: #24566b;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .table-container {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: #eaf1f5;
            padding: 15px;
            color: #24566b;
        }

        td {
            padding: 13px 15px;
            border-bottom: 1px solid #ddd;
        }

        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
        }

        .active {
            background-color: #d1fae5;
            color: #047857;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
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

        .inactive {
            background-color: #fee2e2;
            color: #dc2626;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
        }

        .edit-btn {
            background-color: #2563eb;
            color: white;
            padding: 7px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete-btn {
            background-color: #dc2626;
            color: white;
            padding: 7px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Admin Dashboard - Products</h2>

    </div>
    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="<?= site_url('adminDashboard') ?>">Dashboard</a>
        <a href="<?= site_url('admin-Products') ?>">Products</a>
        <a href="<?= site_url('products') ?>">Clients</a>
        <a href="<?= site_url('orders') ?>">Orders</a>
        <a href="<?= site_url('logout') ?>">Logout</a>
    </div>
    <div class="container">

        <div class="top-section">

            <h2>Products List</h2>

            <div>
                <input type="text" id="search"
                    class="search"
                    placeholder="Search products...">

                <button class="add-btn">+ Add Product</button>
            </div>

        </div>

        <div class="table-container">

            <table id="productTable">

                <tr>
                    <th>S.No.</th>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Client</th>
                    <th>Stock Qty</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </table>

        </div>

    </div>

</body>

</html>