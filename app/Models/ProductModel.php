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
        return $this->insert($data);
    }

    // Get product details with filters and pagination
    public function getProducts($clientId = '', $status = '', $categoryId = '', $search = '', $limit = 5, $offset = 0)
    {
        $this->select('
            products.id,
            products.categories_id,
            products.account_details_id,
            products.product_name,
            products.stock_quantity,
            products.price,
            products.images_of_products,
            products.status,
            products.is_deleted,
            account_details.full_name,
            categories.category_name
        ');

        $this->join('account_details', 'account_details.id = products.account_details_id');
        $this->join('categories', 'categories.id = products.categories_id');

        $this->where('products.is_deleted', 0);

        if ($clientId != '') {
            $this->where('products.account_details_id', $clientId);
        }

        if ($status !== '') {
            $this->where('products.status', $status);
        }

        if ($categoryId != '') {
            $this->where('products.categories_id', $categoryId);
        }

        if ($search != '') {
            $this->like('products.product_name', $search);
        }

        $this->limit($limit, $offset);

        return $this->get()->getResultArray();
    }

    // Get total number of products according to filters
    public function countProducts($clientId = '', $status = '', $categoryId = '', $search = '')
    {
        $this->where('products.is_deleted', 0);

        if ($clientId != '') {
            $this->where('products.account_details_id', $clientId);
        }

        if ($status !== '') {
            $this->where('products.status', $status);
        }

        if ($categoryId != '') {
            $this->where('products.categories_id', $categoryId);
        }

        if ($search != '') {
            $this->like('products.product_name', $search);
        }

        return $this->countAllResults();
    }

    // Soft delete product
    public function deleteProduct($id)
    {
        return $this->where('id', $id)
            ->set(['is_deleted' => 1])
            ->update();
    }
}
