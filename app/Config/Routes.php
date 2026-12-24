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
$routes->get('adminDashboard', 'AdminDashController::dashboard');
//Admin's Client
$routes->get('admin-Products', 'AdminProductsController::index');