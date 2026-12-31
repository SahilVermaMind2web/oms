<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderDetailsModel extends Model
{
    protected $table = 'orders_details';
    protected $primaryKey = 'id';

    // Get order details
    public function getOrderDetails()
    {
        $this->select('
            orders.id,
            account_details.full_name,
            orders.status,
            orders.created_at,
            orders_details.amount
        ');

        $this->join('orders', 'orders.id = orders_details.order_id');

        $this->join('account_details', 'orders.account_details_id = account_details.id');

        return $this->get()->getResultArray();
    }

    // Get total products sold
    public function getTotalProductsSold()
    {
        return $this->selectSum('quantity')->first()['quantity'] ?? 0;
    }

    
}
