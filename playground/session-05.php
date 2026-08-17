<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Product;
use App\PerishableProduct;

// Same objects as Session 4 - only the loading mechanism changed.
$items = [
    new Product("USB Cable", 4.99, 10),
    new PerishableProduct("Milk", 2.49, 20, "2026-09-01"),
];

foreach ($items as $item) {
    echo $item->describe() . PHP_EOL;
}

echo "Fully-qualified class name: " . Product::class . PHP_EOL;
