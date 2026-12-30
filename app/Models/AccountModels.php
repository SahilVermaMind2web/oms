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

    // Get user details using username for login
    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    // Get all clients with their ID and full name for dropdown
    public function getClients()
    {
        $query = $this->select('id, full_name');
        $this->where('user_role', 2);

        return $query->get()->getResultArray();
    }

    // Get the total number of existing admin users
    public function getAdminCount()
    {
        return $this->where('user_role', 1)
            ->get()
            ->getNumRows();
    }

    // Insert new account details into the database
    public function insertAccount($data)
    {
        return $this->insert($data);
    }

    // Get the top 5 clients according to their total sales
    public function getAccountDetails()
    {
        $this->select('
        account_details.id,
        account_details.full_name,
        account_details.e_mail,
        GROUP_CONCAT(DISTINCT products.product_name) AS product_name,
        COUNT(DISTINCT orders.id) AS orders,
        SUM(orders_details.quantity) AS quantity,
        SUM(orders_details.amount) AS sales
    ');

        $this->join('orders', 'orders.account_details_id = account_details.id');
        $this->join('orders_details', 'orders_details.order_id = orders.id');
        $this->join('products', 'products.id = orders_details.product_id');

        $this->where('orders.is_deleted', 0);
        $this->groupBy('account_details.id');
        $this->orderBy('sales', 'DESC');
        $this->limit(5);

        return $this->get()->getResultArray();
    }
}