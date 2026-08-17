<?php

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

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$router->dispatch($_SERVER['REQUEST_METHOD'], $path);
