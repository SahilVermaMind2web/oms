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
        if (!isset($username) || !is_string($username) || empty($username)) {
            return false;
        }

        return $this->where('username', $username)->first();
    }

    // Get all clients with their ID and full name for dropdown
    public function getClients()
    {
        $this->select('id, full_name');

        $role = 2;

        if (is_numeric($role) && in_array($role, [1, 2])) {
            $this->where('user_role', $role);
        }

        return $this->get()->getResultArray();
    }

    // Get the total number of existing admin users
    public function getAdminCount()
    {
        $role = 1;

        if (!is_numeric($role) || !in_array($role, [1, 2])) {
            return 0;
        }

        return $this->where('user_role', $role)
            ->countAllResults();
    }

    // Insert new account details into the database
    public function insertAccount($data)
    {
        // Check whether data is an array
        if (!is_array($data) || empty($data)) {
            return false;
        }

        // Check first name
        if (!isset($data['first_name']) || empty($data['first_name'])) {
            return false;
        }

        // Check last name
        if (!isset($data['last_name']) || empty($data['last_name'])) {
            return false;
        }

        // Check username
        if (!isset($data['username']) || empty($data['username'])) {
            return false;
        }

        // Check email
        if (!isset($data['e_mail']) || empty($data['e_mail'])) {
            return false;
        }

        // Check password
        if (!isset($data['password']) || empty($data['password'])) {
            return false;
        }

        // Check user role
        if (!isset($data['user_role']) || !in_array($data['user_role'], [1, 2])) {
            return false;
        }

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

        // Check limit
        $limit = 5;

        if (is_numeric($limit) && $limit > 0) {
            $this->limit($limit);
        }

        return $this->get()->getResultArray();
    }
}