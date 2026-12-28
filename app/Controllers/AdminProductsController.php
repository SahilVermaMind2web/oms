<?php

namespace App\Controllers; // Defines the controller namespace.

use App\Models\AccountModels; // Imports the AccountModels model.
use App\Models\CategoriesModel; // Imports the CategoriesModel model.

class AdminProductsController extends BaseController
{
    public function index()
    {
        $accountModel = new AccountModels(); // Creates an object of AccountModels.
        $categoryModel = new CategoriesModel(); // Creates an object of CategoriesModel.

        $clientId = $this->request->getGet('client_id'); // Gets the client ID from the GET request.
        $status = $this->request->getGet('status'); // Gets the product status from the GET request.

        $data['products'] = $accountModel->getProducts($clientId, $status); // Fetches products based on client ID and status.
        $data['clients'] = $accountModel->getClients(); // Fetches all clients from the database.
        $data['categories'] = $categoryModel->findAll(); // Fetches all categories from the categories table.

        $data['clientId'] = $clientId; // Stores the selected client ID for the view.
        $data['status'] = $status; // Stores the selected status for the view.

        return view('adminProducts', $data); // Loads the adminProducts view and passes the data.
    }
}