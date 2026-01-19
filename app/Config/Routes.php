<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route
$routes->get('/', 'Auth::login');

// Auth
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');

$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');

$routes->get('logout', 'Auth::logout');

// User
//$routes->get('user/home', 'User\Home::index');

// User pages
//$routes->get('/user/home', 'User\Home::index');
//$routes->get('/user/product/(:num)', 'User\Product::view/$1');
//$routes->get('/user/cart', 'User\Cart::index');
//$routes->post('/user/cart/add', 'User\Cart::add');
//$routes->post('/user/order/place', 'User\Order::place');
// User pages
$routes->group('user', function($routes){

    // Home
    $routes->get('home', 'User\Home::index');

    // Products
    $routes->get('Allproducts', 'User\Product::index');
    $routes->get('product/(:num)', 'User\Product::view/$1');

    // Cart
    $routes->get('cart', 'User\Cart::index');
    $routes->post('cart/add', 'User\Cart::add');
    $routes->get('cart/remove/(:num)', 'User\Cart::remove/$1');

    // Checkout / Order
    $routes->get('checkout', 'User\Checkout::index');
    $routes->post('checkout/place-order', 'User\Checkout::place_order');
});


// Contact form route
$routes->post('/user/contact/send', 'User\Contact::send');



// ================= ADMIN ROUTES =================

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'Dashboard::index');

    // Category CRUD
    $routes->get('category', 'Category::index');
    $routes->get('category/create', 'Category::create');
    $routes->post('category/store', 'Category::store');
    $routes->get('category/edit/(:num)', 'Category::edit/$1');
    $routes->post('category/update/(:num)', 'Category::update/$1');
    $routes->get('category/delete/(:num)', 'Category::delete/$1');

    // ✅ Product CRUD (FIXED)
    $routes->get('product', 'Product::index');          // list page
    $routes->get('product/create', 'Product::create');
    $routes->post('product/store', 'Product::store');
    $routes->get('product/edit/(:num)', 'Product::edit/$1');
    $routes->post('product/update/(:num)', 'Product::update/$1');
    $routes->get('product/delete/(:num)', 'Product::delete/$1');

    // Orders
    $routes->get('order', 'Order::index');
    $routes->get('order/view/(:num)', 'Order::view/$1');
    $routes->post('order/updateStatus/(:num)', 'Order::updateStatus/$1');

}); // <-- This matches the opening $routes->group

// Security
$routes->setAutoRoute(false);
