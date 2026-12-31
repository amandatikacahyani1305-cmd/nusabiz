<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {

    $routes->get('dashboard', 'Dashboard::index');

    // Produk
    $routes->get('products', 'Products::index');

    $routes->group('products', ['filter' => 'role:owner'], static function ($routes) {
        $routes->post('save', 'Products::save');
        $routes->post('archive/(:num)', 'Products::archive/$1');
        $routes->post('restore/(:num)', 'Products::restore/$1');
        $routes->post('delete/(:num)', 'Products::delete/$1');
        $routes->post('adjust-stock/(:num)', 'Products::adjustStock/$1');
        $routes->get('archived', 'Products::archived');
    });

    // Kasir
    $routes->get('cashier', 'Cashier::index');
    $routes->post('cashier/checkout', 'Cashier::checkout');

    // Laporan
    $routes->get('reports', 'Reports::index', ['filter' => 'role:owner']);

    // Produk rusak / waste
    $routes->get('waste', 'Waste::index');
    $routes->post('waste/save', 'Waste::save', ['filter' => 'role:owner']);
});