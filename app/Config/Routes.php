<?php

use App\Filters\AuthFilter;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('/customer/login', 'CustomerController::viewLogin');
$routes->get('/customer/register', 'CustomerController::viewRegister');
$routes->post('/customer/create', 'CustomerController::createcustomer');
$routes->post('/customer/verifylogin', 'CustomerController::verifyLogin');
$routes->get('/customer/dashboard', 'CustomerController::dashboard');
$routes->get('/customer/logout', 'CustomerController::logout');

 