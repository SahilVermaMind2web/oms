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
        return $this->select('account_details.full_name,account_details.e_mail,products.product_name,COUNT( orders.id) AS orders,SUM(orders_details.quantity) AS quantity,SUM(orders_details.amount) AS sales')
            ->join('orders', 'orders.account_details_id = account_details.id')
            ->join('orders_details', 'orders_details.order_id = orders.id')
            ->join('products', 'products.id = orders_details.product_id')
            ->where('orders.is_deleted', 0)
            ->groupBy(['account_details.id'])
            ->orderBy('sales', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();
    }

    // For the Admin's Products dropdown
    public function getProducts($clientId = '', $status = '')
    {
        $this->select('products.id, account_details.id AS client_id, account_details.full_name, products.product_name, products.images_of_products, products.stock_quantity, products.price, products.is_deleted');

        $this->join('products', 'account_details.id = products.account_details_id');

        if ($clientId != '') {
            $this->where('products.account_details_id', $clientId);
        }

        if ($status !== '') {
            $this->where('products.is_deleted', $status);
        }

        return $this->findAll();
    }
    public function getClients()
    {
        return $this->select('id, full_name')
            ->get()
            ->getResultArray();
    }
}
