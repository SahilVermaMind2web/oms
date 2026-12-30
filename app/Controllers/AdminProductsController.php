<?php

namespace App\Controllers;

use App\Models\CategoriesModel;
use App\Models\AccountModels;
use App\Models\ProductModel;

class AdminProductsController extends BaseController
{
    public function index()
    {
        // Create model objects
        $productModel = new ProductModel();
        $accountModel = new AccountModels();
        $categoryModel = new CategoriesModel();

        // Get filter values from URL
        $clientId = $this->request->getGet('client_id') ?? '';
        $status = $this->request->getGet('status') ?? '';
        $search = $this->request->getGet('search') ?? '';
        $categoryId = $this->request->getGet('category_id') ?? '';

        // Set products per page
        $limit = 5;

        // Get current page number
        $page = (int) ($this->request->getGet('page') ?? 1);

        if ($page < 1) {
            $page = 1;
        }

        // Get total products according to filters
        $totalProducts = $productModel->countProducts(
            $clientId,
            $status,
            $categoryId,
            $search
        );

        // Calculate total pages
        $totalPages = (int) ceil($totalProducts / $limit);

        if ($totalPages == 0) {
            $page = 1;
        } elseif ($page > $totalPages) {
            $page = $totalPages;
        }

        // Calculate offset
        $offset = ($page - 1) * $limit;

        // Get products according to filters and pagination
        $data['products'] = $productModel->getProducts(
            $clientId,
            $status,
            $categoryId,
            $search,
            $limit,
            $offset
        );

        // Get all clients
        $data['clients'] = $accountModel->getClients();

        // Get all categories
        $data['categories'] = $categoryModel->get()->getResultArray();

        // Send filter values to view
        $data['search'] = $search;
        $data['clientId'] = $clientId;
        $data['categoryId'] = $categoryId;
        $data['status'] = $status;

        // Send pagination values to view
        $data['totalPages'] = $totalPages;
        $data['currentPage'] = $page;

        // Display admin products page
        return view('adminProducts', $data);
    }

    public function addProduct()
    {
        // Create ProductModel object
        $productModel = new ProductModel();

        // Get product details from form
        $data = [
            'product_name'       => $this->request->getPost('product_name'),
            'images_of_products' => $this->request->getPost('images_of_products'),
            'account_details_id' => $this->request->getPost('account_details_id'),
            'categories_id'      => $this->request->getPost('category_id'),
            'stock_quantity'     => $this->request->getPost('stock_quantity'),
            'price'              => $this->request->getPost('price')
        ];

        // Insert product details
        $productModel->addProduct($data);

        return redirect()->to(site_url('admin-Products'));
    }

    public function delete($id)
    {
        // Create ProductModel object
        $productModel = new ProductModel();

        // Delete product
        $productModel->deleteProduct($id);

        return redirect()->to(site_url('admin-Products'));
    }
}
