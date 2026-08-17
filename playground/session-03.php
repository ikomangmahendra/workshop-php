<?php

require __DIR__ . '/../src/Product.php';
require __DIR__ . '/../src/PerishableProduct.php';

$items = [
    new Product("USB Cable", 4.99, 10),
    new PerishableProduct("Milk", 2.49, 20, "2026-09-01"),
    new PerishableProduct("Bread", 3.29, 15, "2026-08-25"),
];

foreach ($items as $item) {
    echo $item->describe() . PHP_EOL;
}
