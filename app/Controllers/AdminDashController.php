<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AdminDashController extends BaseController
{
    public function dashboard()
    {
        $adminModel = new AdminModel();

        $data = [
            'totalProductsSold' => $adminModel->getTotalProductsSold(),
            'totalOrders' => $adminModel->getTotalOrders(),
            'totalClients' => $adminModel->getTotalClients(),
            'topClients' => []
        ];

        return view('adminDashboard', $data);
    }
    // public function dashboard
}
