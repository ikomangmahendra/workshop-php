<?php

session_start();

// If this request maps to a real file (e.g. /build/assets/app-XYZ.css),
// let the built-in PHP server serve it directly instead of routing it.
$requestedFile = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($_SERVER['REQUEST_URI'] !== '/' && is_file($requestedFile)) {
    return false;
}

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\ProductController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\AuthController;
use App\Controllers\ReportController;

$router = new Router();

$homeController = new HomeController();
$router->get('/', [$homeController, 'index']);
$router->get('/about', [$homeController, 'about']);

$productController = new ProductController();
$router->get('/products', [$productController, 'index']);
$router->get('/product', [$productController, 'show']);
$router->get('/products/create', [$productController, 'createForm']);
$router->post('/products/create', [$productController, 'store']);
$router->get('/product/edit', [$productController, 'editForm']);
$router->post('/product/edit', [$productController, 'update']);
$router->post('/product/delete', [$productController, 'destroy']);

$cartController = new CartController();
$router->get('/cart', [$cartController, 'index']);
$router->post('/cart/add', [$cartController, 'add']);
$router->post('/cart/update', [$cartController, 'update']);
$router->post('/cart/remove', [$cartController, 'remove']);

$checkoutController = new CheckoutController();
$router->get('/checkout', [$checkoutController, 'show']);
$router->post('/checkout', [$checkoutController, 'process']);
$router->get('/checkout/complete', [$checkoutController, 'complete']);

$authController = new AuthController();
$router->get('/login', [$authController, 'showLogin']);
$router->post('/login', [$authController, 'login']);
$router->post('/logout', [$authController, 'logout']);

$reportController = new ReportController();
$router->get('/reports', [$reportController, 'index']);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$router->dispatch($_SERVER['REQUEST_METHOD'], $path);
