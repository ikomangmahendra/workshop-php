<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;

$router = new Router();

$router->get('/', function () {
    echo "Welcome to the POS app!";
});

$router->get('/about', function () {
    echo "A simple point-of-sale app built with native PHP, MariaDB, and Tailwind CSS.";
});

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$router->dispatch($_SERVER['REQUEST_METHOD'], $path);
