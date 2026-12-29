<?php

namespace App\Controllers;

use App\Models\CategoriesModel;
use App\Models\AccountModels;
use App\Models\ProductModel;

class AdminProductsController extends BaseController
{
    public function index()
    {
        $accountModel = new AccountModels();
        $categoryModel = new CategoriesModel();

        // Get filter values from URL
        $clientId = $this->request->getGet('client_id') ?? '';
        $status = $this->request->getGet('status') ?? '';
        $search = $this->request->getGet('search') ?? '';
        $categoryId = $this->request->getGet('category_id') ?? '';

        // Pagination settings
        $limit = 5;
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));

        // Count total products
        $totalProducts = $accountModel->countProducts(
            $clientId,
            $status,
            $categoryId,
            $search
        );

        // Calculate total pages
        $totalPages = ceil($totalProducts / $limit);

        // Check requested page
        if ($totalPages > 0 && $page > $totalPages) {
            $page = $totalPages;
        }

        // Calculate offset
        $offset = ($page - 1) * $limit;

        // Get products
        $data['products'] = $accountModel->getProducts(
            $clientId,
            $status,
            $categoryId,
            $search,
            $limit,
            $offset
        );

        // Get clients and categories
        $data['clients'] = $accountModel->getClients();
        $data['categories'] = $categoryModel->findAll();

        // Pass filter values to view
        $data['search'] = $search;
        $data['clientId'] = $clientId;
        $data['categoryId'] = $categoryId;
        $data['status'] = $status;

        // Pass pagination values
        $data['totalPages'] = $totalPages;
        $data['currentPage'] = $page;

        return view('adminProducts', $data);
    }
}
