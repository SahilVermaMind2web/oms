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

    // Get all clients for dropdown
    public function getClients()
    {
        $query = $this->db->table('account_details');

        $query->select('id, full_name');
        $query->where('user_role', 2);

        return $query->get()->getResultArray();
    }

    // Get top 5 clients according to their sales
    public function getAccountDetails()
    {
        $query = $this->db->table('account_details');

        $query->select('
            account_details.id,
            account_details.full_name,
            account_details.e_mail,
            COUNT(DISTINCT orders.id) AS orders,
            SUM(orders_details.quantity) AS quantity,
            SUM(orders_details.amount) AS sales
        ');

        $query->join('orders', 'orders.account_details_id = account_details.id');
        $query->join('orders_details', 'orders_details.order_id = orders.id');

        $query->where('orders.is_deleted', 0);
        $query->groupBy('account_details.id');
        $query->orderBy('sales', 'DESC');
        $query->limit(5);

        return $query->get()->getResultArray();
    }

    // Get products with search, filters and pagination
    public function getProducts($clientId = '', $status = '0', $categoryId = '', $search = '', $limit = 5, $offset = 0)
    {
        $query = $this->db->table('account_details');

        $query->select('
            products.id,
            products.product_name,
            products.price,
            products.stock_quantity,
            products.images_of_products,
            products.is_deleted,
            account_details.full_name,
            categories.category_name
        ');

        $query->join('products', 'account_details.id = products.account_details_id');
        $query->join('categories', 'products.categories_id = categories.id');

        if ($clientId != '') {
            $query->where('products.account_details_id', $clientId);
        }

        if ($status != '') {
            $query->where('products.is_deleted', $status);
        }

        if ($categoryId != '') {
            $query->where('products.categories_id', $categoryId);
        }

        if ($search != '') {
            $query->like('products.product_name', $search);
        }

        $query->limit($limit, $offset);

        return $query->get()->getResultArray();
    }

    // Count total products according to selected filters
    public function countProducts($clientId = '', $status = '0', $categoryId = '', $search = '')
    {
        $query = $this->db->table('account_details');

        $query->join('products', 'account_details.id = products.account_details_id');
        $query->join('categories', 'products.categories_id = categories.id');

        if ($clientId != '') {
            $query->where('products.account_details_id', $clientId);
        }

        if ($status != '') {
            $query->where('products.is_deleted', $status);
        }

        if ($categoryId != '') {
            $query->where('products.categories_id', $categoryId);
        }

        if ($search != '') {
            $query->like('products.product_name', $search);
        }

        $query->selectCount('products.id', 'total');

        $result = $query->get()->getRowArray();

        return $result['total'];
    }
}
