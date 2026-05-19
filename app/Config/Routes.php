<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->match(['get', 'post'], 'register', 'AuthController::register');
$routes->match(['get', 'post'], 'login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');





$routes->get('account', 'AccountController::index');
$routes->post('account/update', 'AccountController::updateProfile'); 

$routes->post('account/add-address', 'AccountController::addAddress');
$routes->post('account/update-address/(:num)', 'AccountController::updateAddress/$1');

// seller 

// --- PLACE AT THE TOP OF THE FILE ---
$routes->get('seller/dashboard', 'SellerController::index');
$routes->get('seller/logout', 'SellerAuthController::logout');
$routes->get('seller/login', 'SellerAuthController::login');
$routes->post('seller/login', 'SellerAuthController::login');
$routes->get('seller/apply', 'SellerAuthController::apply');
$routes->post('seller/apply', 'SellerAuthController::apply');
$routes->get('seller/applied', 'SellerAuthController::applied');
$routes->post('seller/add-product', 'SellerController::addProduct');


/* --- API Routes for React --- */
$routes->get('api/products', 'ApiController::getProducts');
$routes->post('api/cart/add', 'ApiController::addToCart');
$routes->get('api/cart', 'ApiController::getCartItems');

// Add this to your Routes.php
$routes->get('product/(:num)', 'ProductController::view/$1');
$routes->get('cart', 'CartController::index');
// Place this near your other routes
$routes->post('api/cart/update', 'CartController::update'); 
$routes->get('cart/delete/(:num)', 'CartController::delete/$1');
// NOTE: Removed duplicate $routes->post('api/cart/add', 'CartController::add') — ApiController::addToCart handles this

$routes->get('seller/delete-product/(:num)', 'SellerController::deleteProduct/$1');
$routes->post('seller/update-product/(:num)', 'SellerController::updateProduct/$1');

$routes->post('cart/process-checkout', 'CartController::processCheckout');

$routes->post('seller/update-order-status/(:num)', 'SellerController::updateOrderStatus/$1');
$routes->post('seller/submit-rating/(:num)',        'SellerController::submitRating/$1');
$routes->post('account/change-password', 'AccountController::changePassword');
$routes->post('account/cancel-order', 'AccountController::cancelOrder');
$routes->post('account/submit-review', 'AccountController::submitReview');
$routes->post('account/verify-email', 'AccountController::verifyEmail');
$routes->post('account/delete-account', 'AccountController::deleteAccount');
$routes->get('account/verify-process', 'AccountController::verifyEmailLink');
$routes->post('account/process-verification', 'AccountController::processVerification');
// --- SEARCH ROUTES ---
$routes->get('search',              'SearchController::index');
$routes->get('search/quick',        'SearchController::quick');
$routes->get('search/autocomplete', 'SearchController::autocomplete');

// --- MAIN ROUTES ---

// --- ADMIN ROUTES ---
$routes->group('admin', function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('approve/(:num)', 'AdminController::approveApplication/$1');
    $routes->get('reject/(:num)', 'AdminController::rejectApplication/$1');
});

// check email etc

$routes->post('seller/check-email', 'SellerAuthController::checkEmail');