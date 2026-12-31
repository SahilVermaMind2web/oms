 <!DOCTYPE html>
 <html>

 <head>
     <title>Admin Orders</title>
     <link rel="stylesheet" href="<?= base_url('css/adminOrders.css') ?>">
 </head>

 <body>

     <div class="header">
         <h2>Admin Dashboard - Orders</h2>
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

         <h2>Orders Details</h2>

         <div class="table-container">

             <table>

                 <tr>
                     <th>Order ID</th>
                     <th>Customer Name</th>
                     <th>Status</th>
                     <th>Created At</th>
                     <th>Amount</th>
                     <th>Action</th>
                 </tr>

                 <?php $orders = $orders ?? []; ?>

                 <?php if (!empty($orders)) { ?>

                     <?php foreach ($orders as $row) { ?>

                         <tr>
                             <td><?= esc($row['id']) ?></td>
                             <td><?= esc($row['full_name']) ?></td>
                             <td><?= esc($row['status']) ?></td>
                             <td><?= esc($row['created_at']) ?></td>
                             <td><?= esc($row['amount']) ?></td>
                             <td>
                                 <a href="<?= site_url('editOrder/' . $row['id']) ?>" class="btn-edit">Edit</a>

                                 <a href="<?= site_url('deleteOrder/' . $row['id']) ?>"
                                     class="btn-delete"
                                     onclick="return confirm('Are you sure you want to delete this order?')">
                                     Delete
                                 </a>
                             </td>
                         </tr>

                     <?php } ?>

                 <?php } else { ?>

                     <tr>
                         <td colspan="6">No orders found!</td>
                     </tr>

                 <?php } ?>

             </table>

         </div>

     </div>

 </body>

 </html>