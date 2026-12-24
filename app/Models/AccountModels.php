<?php

namespace App\Models;

use CodeIgniter\Model;

class AccountModels extends Model
{
    protected $table = 'account_details';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'first_name',
        'last_name',
        'full_name',
        'username',
        'e_mail',
        'password',
        'user_role'
    ];

    public function insertAccount($data)
    {
        return $this->insert($data);
    }

    public function getAccountDetails()
    {
        return $this->db->table('account_details')
            ->select('account_details.full_name,account_details.e_mail,products.product_name,COUNT(DISTINCT orders.id) AS orders,SUM(orders_details.quantity) AS quantity,SUM(orders_details.amount) AS sales   ')
            ->join('orders', 'orders.account_details_id = account_details.id')
            ->join('orders_details', 'orders_details.order_id = orders.id')
            ->join('products', 'products.id = orders_details.product_id')
            ->where('orders.is_deleted', 0)
            ->where('orders_details.is_deleted', 0)
            ->where('products.is_deleted', 0)
            ->where('orders.status !=', 6)
            ->groupBy(['account_details.id'])
            ->orderBy('sales', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();
    }
}
