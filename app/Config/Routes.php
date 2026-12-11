<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Pelanggan
$routes->get('/', 'Menu::index');
$routes->post('cart', 'Menu::cart');

$routes->get('checkout', 'Checkout::index');
$routes->post('checkout', 'Checkout::store');

$routes->get('status/(:num)', 'Status::show/$1');

$routes->get('upload/(:num)', 'Upload::form/$1');
$routes->post('upload/(:num)', 'Upload::store/$1');

// Route untuk memeriksa dan memperbarui status pembayaran QRIS
$routes->post('payment/expire/(:num)', 'Upload::expire/$1');

$routes->get('review/(:num)', 'Review::form/$1');
$routes->post('review/(:num)', 'Review::store/$1');

// Auth
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

// Owner / Kasir
$routes->group('owner', ['namespace' => 'App\Controllers\Owner'], static function ($routes) {
    $routes->get('orders', 'Orders::index');
    $routes->post('orders', 'Orders::action');

    $routes->get('orders/manual', 'Orders::manual');
    $routes->post('orders/manual', 'Orders::simpanManual');

    $routes->get('menu', 'Menu::index');
    $routes->post('menu', 'Menu::action');

    $routes->get('riwayat', 'Riwayat::index');
    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/xlsx', 'Laporan::xlsx');
    $routes->get('laporan/csv', 'Laporan::csv');
    $routes->get('qrmeja', 'QrMeja::index');

    $routes->get('ulasan', 'Ulasan::index');

    $routes->get('kasir', 'Kasir::index');
    $routes->post('kasir', 'Kasir::action');
});