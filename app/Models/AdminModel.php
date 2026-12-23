<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    public function getTotalOrders()
    {
        return $this->db->table('order_details')->countAllResults();
    }

    public function getTotalClients()
    {
        return $this->db->table('customers_details')->countAllResults();
    }

    public function getTotalProductsSold()
    {
        return $this->db->table('order_details')->selectSum('quantity')->get()->getRow()->quantity;
    }
}
