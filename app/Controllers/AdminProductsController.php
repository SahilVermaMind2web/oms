<?php

namespace App\Controllers;

class AdminProductsController extends BaseController
{
    public function index()
    {
        return view('adminProducts');
    }
}
