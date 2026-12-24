<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    public function getTotalOrders()
    {
        return $this->db->table('orders_details')->countAllResults();
    }

    public function getTotalProductsSold()
    {
        return $this->db->table('orders_details')->selectSum('quantity')->get()->getRow()->quantity;
    }
}
