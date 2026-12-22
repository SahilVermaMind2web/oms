<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
// Login page view and submit
$routes->get('login', 'LoginController::login');
$routes->post('loginSubmit', 'LoginController::submit');
// SignUp page view and submit
$routes->get('signUp', 'SignUpController::signUp');
$routes->post('signUpSubmit', 'SignUpController::submit');
