<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Product;

$cable = new Product("USB Cable", 4.99, 10);
$mouse = new Product("Wireless Mouse", 19.99, 3);

echo $cable->describe() . PHP_EOL;
echo $mouse->describe() . PHP_EOL;

$cable->setPrice(-10);
echo "Price after setPrice(-10): " . $cable->getPrice() . PHP_EOL;

// Uncommenting the next line would now be a fatal error - price is private:
// echo $cable->price;
