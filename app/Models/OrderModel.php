<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders_details';
    protected $allowedFields = ['id', 'product_id', 'order_id', 'quantity', 'unit_price', 'amount', 'is_deleted'];
    public function getTotalOrders()
    {
        return $this->db->table('orders_details')->countAllResults();
    }

    public function getTotalProductsSold()
    {
        return $this->db->table('orders_details')->selectSum('quantity')->get()->getRow()->quantity;
    }
}
