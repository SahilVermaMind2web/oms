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

        // Check filter values
        if (!is_numeric($clientId) && !empty($clientId)) {
            $clientId = '';
        }

        if (!in_array($status, ['', '0', '1'])) {
            $status = '';
        }

        if (!is_string($search)) {
            $search = '';
        }

        if (!is_numeric($categoryId) && !empty($categoryId)) {
            $categoryId = '';
        }

        $search = ($search);

        // Set products per page
        $limit = 7;

        // Get current page number
        $page = $this->request->getGet('page') ?? 1;

        if (!is_numeric($page) || $page < 1) {
            $page = 1;
        }

        $page = (int) $page;

        // Calculate offset
        $offset = ($page - 1) * $limit;

        // Store all parameters in an array
        $checks = [
            'clientId'   => $clientId,
            'status'     => $status,
            'categoryId' => $categoryId,
            'search'     => $search,
            'limit'      => $limit,
            'offset'     => $offset
        ];

        // Check whether checks is an array
        if (!is_array($checks) || empty($checks)) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Get total products according to filters
        $totalProducts = $productModel->countProducts($checks);

        // Calculate total pages
        $totalPages = (int) ceil($totalProducts / $limit);

        if ($totalPages == 0) {
            $page = 1;
        } elseif ($page > $totalPages) {
            $page = $totalPages;
        }

        // Calculate offset again after checking page
        $offset = ($page - 1) * $limit;

        // Update offset in array
        $checks['offset'] = $offset;

        // Get products according to filters and pagination
        $data['products'] = $productModel->getProducts($checks);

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





    // Add new product
    public function addProduct()
    {
        // Create ProductModel object
        $productModel = new ProductModel();

        // Get product details from form
        $data = [
            'product_name'        => $this->request->getPost('product_name'),
            'images_of_products'  => $this->request->getPost('images_of_products'),
            'account_details_id'  => $this->request->getPost('account_details_id'),
            'categories_id'       => $this->request->getPost('category_id'),
            'stock_quantity'      => $this->request->getPost('stock_quantity'),
            'price'               => $this->request->getPost('price'),
            'status'              => 1,
            'is_deleted'          => 0
        ];

        // Check whether data is an array
        if (!is_array($data) || empty($data)) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Check product name
        if (!isset($data['product_name']) || empty(($data['product_name']))) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Check price
        if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] < 0) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Check stock quantity
        if (!isset($data['stock_quantity']) || !is_numeric($data['stock_quantity']) || $data['stock_quantity'] < 0 || (int)$data['stock_quantity'] != $data['stock_quantity']) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Check client ID
        if (!isset($data['account_details_id']) || !is_numeric($data['account_details_id']) || $data['account_details_id'] <= 0) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Check category ID
        if (!isset($data['categories_id']) || !is_numeric($data['categories_id']) || $data['categories_id'] <= 0) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Check status
        if (!isset($data['status']) || !in_array($data['status'], [0, 1])) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Insert product details
        $productModel->addProduct($data);

        return redirect()->to(site_url('admin-Products'));
    }




    // Soft delete product
    public function deleteProduct($id)
    {
        // Create ProductModel object
        $productModel = new ProductModel();

        // Check product ID
        if (!isset($id) || !is_numeric($id) || $id <= 0) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Delete product
        $productModel->deleteProduct($id);

        return redirect()->to(site_url('admin-Products'));
    }




    // Update product
    public function updateProduct($id)
    {
        // Create ProductModel object
        $productModel = new ProductModel();

        // Check product ID
        if (!is_numeric($id) || $id <= 0) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Get updated product details from form
        $updatedData = [
            'product_name'       => $this->request->getPost('product_name'),
            'images_of_products' => $this->request->getPost('images_of_products'),
            'account_details_id' => $this->request->getPost('account_details_id'),
            'categories_id'      => $this->request->getPost('category_id'),
            'stock_quantity'     => $this->request->getPost('stock_quantity'),
            'price'              => $this->request->getPost('price')
        ];

        // Check product name
        if (empty($updatedData['product_name'])) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Check price
        if (!is_numeric($updatedData['price']) || $updatedData['price'] < 0) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Check stock quantity
        if (
            !is_numeric($updatedData['stock_quantity']) ||
            $updatedData['stock_quantity'] < 0 ||
            (int)$updatedData['stock_quantity'] != $updatedData['stock_quantity']
        ) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Check client ID
        if (!is_numeric($updatedData['account_details_id']) || $updatedData['account_details_id'] <= 0) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Check category ID
        if (!is_numeric($updatedData['categories_id']) || $updatedData['categories_id'] <= 0) {
            return redirect()->to(site_url('admin-Products'));
        }

        // Update product details
        $productModel->updateProduct($id, $updatedData);

        return redirect()->to(site_url('admin-Products'));
    }
}
