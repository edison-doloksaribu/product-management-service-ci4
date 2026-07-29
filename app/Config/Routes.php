<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'ProductController::index');
$routes->get('dashboard', 'ProductController::index');
$routes->get('test-db', 'TestDatabase::index');
$routes->get('tambah_produk', 'ProductController::createProduct');
$routes->get('products', 'ProductController::index');
$routes->post('products/store', 'ProductController::store');
$routes->post('products/update/(:num)', 'ProductController::update/$1');
$routes->get('products/delete/(:num)', 'ProductController::delete/$1');
