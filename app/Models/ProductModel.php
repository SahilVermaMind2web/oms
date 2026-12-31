<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'product_name',
        'images_of_products',
        'account_details_id',
        'categories_id',
        'stock_quantity',
        'price',
        'status',
        'is_deleted'
    ];

    // Add new product
    public function addProduct($data)
    {
        // Check whether data is an array
        if (!is_array($data) || empty($data)) {
            return false;
        }

        // Check product name
        if (!isset($data['product_name']) || empty(($data['product_name']))) {
            return false;
        }

        // Check price
        if (!array_key_exists('price', $data) || !is_numeric($data['price'])) {
            return false;
        }

        // Check stock quantity
        if (!isset($data['stock_quantity']) || !is_numeric($data['stock_quantity'])) {
            return false;
        }

        // Check category ID
        if (!isset($data['categories_id']) || !is_numeric($data['categories_id'])) {
            return false;
        }

        // Check account ID
        if (!isset($data['account_details_id']) || !is_numeric($data['account_details_id'])) {
            return false;
        }

        // Check status
        if (!isset($data['status']) || !in_array($data['status'], [0, 1])) {
            return false;
        }

        return $this->insert($data);
    }


    // Get product details with checks and pagination
    // Get products with filters and pagination
    public function getProducts($checks)
    {
        $this->select('products.*, account_details.full_name');

        $this->join(
            'account_details',
            'account_details.id = products.account_details_id'
        );

        if (!empty($checks['search'])) {
            $this->like('products.product_name', $checks['search']);
        }

        if (!empty($checks['clientId'])) {
            $this->where('products.account_details_id', $checks['clientId']);
        }

        if (!empty($checks['categoryId'])) {
            $this->where('products.categories_id', $checks['categoryId']);
        }

        if ($checks['status'] !== '') {
            $this->where('products.status', $checks['status']);
        }

        // Apply limit and offset
        $this->limit($checks['limit'], $checks['offset']);

        return $this->findAll();
    }

    // Get total number of products according to checks
    public function countProducts($checks = [])
    {
        if (!is_array($checks)) {
            return false;
        }

        $this->where('products.is_deleted', 0);

        // Check client ID
        if (isset($checks['clientId']) && is_numeric($checks['clientId']) && !empty($checks['clientId'])) {
            $this->where('products.account_details_id', $checks['clientId']);
        }

        // Check status
        if (isset($checks['status']) && in_array($checks['status'], [0, 1, '0', '1'])) {
            $this->where('products.status', $checks['status']);
        }

        // Check category ID
        if (isset($checks['categoryId']) && is_numeric($checks['categoryId']) && !empty($checks['categoryId'])) {
            $this->where('products.categories_id', $checks['categoryId']);
        }

        // Check search
        if (isset($checks['search']) && !empty(trim($checks['search']))) {
            $this->like('products.product_name', trim($checks['search']));
        }

        return $this->countAllResults();
    }


    // Soft delete product
    public function deleteProduct($id)
    {
        if (!isset($id) || !is_numeric($id) || $id <= 0) {
            return false;
        }

        return $this->where('id', $id)
            ->set(['is_deleted' => 1])
            ->update();
    }

    // Update Product
    // Get product details for editing
    public function editProduct($id)
    {
        return $this->select('products.product_name, products.images_of_products, account_details.full_name, products.stock_quantity, products.price, products.status')
            ->join('account_details', 'account_details.id = products.account_details_id')
            ->where('products.id', $id)
            ->get()
            ->getRowArray();
    }
}
