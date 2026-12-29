<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\CustomerModel;
use App\Models\AccountModels;

class AdminDashController extends BaseController
{
    public function dashboard()
    {
        $orderModel = new OrderModel();
        $customerModel = new CustomerModel();
        $accountModel = new AccountModels();

        $data = [
            'totalProductsSold' => $orderModel->getTotalProductsSold(),

            'totalOrders' => $orderModel->getTotalOrders(),

            'totalClients' => $customerModel->getTotalClients(),

            'topClients' => $accountModel->getAccountDetails()
        ];

        return view('admin-Dashboard', $data);
    }
}