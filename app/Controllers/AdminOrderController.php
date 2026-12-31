<?php

namespace App\Controllers;

use App\Models\OrderDetailsModel;

class AdminOrderController extends BaseController
{
    public function index()
    {
        // Create model object
        $orderModel = new OrderDetailsModel();

        // Get order details
        $orders = $orderModel->getOrderDetails();

        // Send data to view
        return view('adminOrders', ['orders' => $orders]);
    }
}