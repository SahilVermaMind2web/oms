<?php

namespace App\Models;

use CodeIgniter\Model;


class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_name', 'images_of_products', 'account_details_id', 'categories_id', 'stock_quantity', 'price'];

    public function addProduct($data)
    {
        return $this->insert($data);
    }
}
