<?php

require __DIR__ . '/../src/Product.php';
require __DIR__ . '/../src/PerishableProduct.php';

$items = [
    new Product("USB Cable", 4.99, 10),
    new PerishableProduct("Milk", 2.49, 20, "2026-09-01"),
];

foreach ($items as $item) {
    $inStock = $item->isInStock() ? 'yes' : 'no';
    $discounted = number_format($item->applyDiscount(20), 2);

    echo "{$item->getName()} | in stock: {$inStock} | price: {$item->getDisplayPrice()} | 20% off: \${$discounted}" . PHP_EOL;
}
