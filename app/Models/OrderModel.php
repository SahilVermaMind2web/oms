<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id', 'account_details_id', 'total_price', 'status', 'created_at', 'updated_at', 'is_deleted'];

    // Get order details
    public function getOrderDetails()
    {
        $this->select('orders.id,account_details.full_name,orders.status,orders.created_at,orders_details.amount');

        $this->join('account_details', 'orders.account_details_id = account_details.id');
        $this->join('orders_details', 'orders.id = orders_details.order_id');

        return $this->get()->getResultArray();
    }
    // Get total orders
    public function getTotalOrders()
    {
        return $this->countAllResults();
    }
}