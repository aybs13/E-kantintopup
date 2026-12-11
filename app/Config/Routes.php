<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth
$routes->get('/', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

// Sends each role to its own dashboard
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Students
$routes->group('', ['filter' => 'role:mahasiswa'], static function ($routes) {
    $routes->get('kantin', 'Student::index');
    $routes->post('kantin/buy/(:num)', 'Student::buy/$1');
    $routes->get('receipt/(:num)', 'Student::receipt/$1');

    $routes->get('topup', 'Topup::index');
    $routes->post('topup', 'Topup::create');
    $routes->get('topup/status/(:segment)', 'Topup::status/$1');
});

// Midtrans HTTP notification (server to server, no session, CSRF exempt)
$routes->post('topup/notify', 'Topup::notify');

// Admin
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('/', 'Admin\Overview::index');

    $routes->get('products/new', 'Admin\Products::new');
    $routes->post('products', 'Admin\Products::create');
    $routes->get('products/(:num)/edit', 'Admin\Products::edit/$1');
    $routes->post('products/(:num)', 'Admin\Products::update/$1');
    $routes->post('products/(:num)/delete', 'Admin\Products::delete/$1');

    $routes->get('users/new', 'Admin\Users::new');
    $routes->post('users', 'Admin\Users::create');
    $routes->get('users/(:num)/edit', 'Admin\Users::edit/$1');
    $routes->post('users/(:num)', 'Admin\Users::update/$1');
    $routes->post('users/(:num)/delete', 'Admin\Users::delete/$1');
});
