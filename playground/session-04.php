<?php

require __DIR__ . '/../src/Product.php';
require __DIR__ . '/../src/PerishableProduct.php';

$items = [
    new Product("USB Cable", 4.99, 10),
    new PerishableProduct("Milk", 2.49, 20, "2026-09-01"),
];

// TODO: loop over $items and print isInStock(), getDisplayPrice(), and applyDiscount(20) for each
