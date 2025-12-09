<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('products', 'Home::products');
$routes->get('products/(:segment)', 'Home::products/$1');
$routes->get('detail/(:num)', 'Home::detail/$1');

// Order/Cart routes
$routes->get('cart', 'OrderController::viewCart');
$routes->post('cart/add', 'OrderController::addToCart');
$routes->post('cart/update', 'OrderController::updateCart');
$routes->get('cart/remove/(:num)', 'OrderController::removeFromCart/$1');
$routes->match(['get', 'post'], 'checkout', 'OrderController::checkout');
$routes->match(['get', 'post'], 'cashier/(:num)', 'OrderController::cashier/$1');
