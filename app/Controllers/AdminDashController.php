<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\AccountModels;
use App\Models\OrderDetailsModel;
use App\Models\OrderModel;

class AdminDashController extends BaseController
{
    public function dashboard()
    {
        $orderDetailsModel = new OrderDetailsModel();
        $orderModel = new OrderModel();
        $customerModel = new CustomerModel();
        $accountModel = new AccountModels();

        $data = [
            'totalProductsSold' => $orderDetailsModel->getTotalProductsSold(),
            'totalOrders' => $orderModel->getTotalOrders(),
            'totalClients' => $customerModel->getTotalClients(),
            'topClients' => $accountModel->getAccountDetails()
        ];

        // Check top clients data
        if (!is_array($data['topClients'])) {
            $data['topClients'] = [];
        }

        // Check total products sold
        if (!is_numeric($data['totalProductsSold'])) {
            $data['totalProductsSold'] = 0;
        }

        // Check total orders
        if (!is_numeric($data['totalOrders'])) {
            $data['totalOrders'] = 0;
        }

        // Check total clients
        if (!is_numeric($data['totalClients'])) {
            $data['totalClients'] = 0;
        }

        return view('adminDashboard', $data);
    }
}