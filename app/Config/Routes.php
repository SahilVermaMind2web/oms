<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Login page view and submit
$routes->get('login', 'LoginController::login');
$routes->post('loginSubmit', 'LoginController::submit');
// SignUp page view and submit
$routes->get('signUp', 'SignUpController::signUp');
$routes->post('signUpSubmit', 'SignUpController::submit');
// Homepage and about page
$routes->get('/', 'HomePageController::index');
$routes->get('aboutPage', 'HomePageController::about');
// Admin Dashboard
$routes->get('admin-Dashboard', 'AdminDashController::dashboard');
//Admin's Product   
$routes->get('admin-Products', 'AdminProductsController::index');
$routes->post('add-Products', 'AdminProductsController::addProduct');
$routes->get('delete/(:num)', 'AdminProductsController::deleteProduct/$1');
$routes->get('edit-Product/(:num)', 'AdminProductsController::edit/$1');
//Admin's Orders
$routes->get('admin-Orders', 'AdminOrderController::index');