<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Database\Connection;
use App\Repositories\ProductRepository;

$repo = new ProductRepository(Connection::get());

function printProducts(ProductRepository $repo, string $label): void
{
    echo "{$label}:" . PHP_EOL;
    foreach ($repo->all() as $product) {
        echo "  #{$product['id']} {$product['name']} - qty {$product['quantity']}" . PHP_EOL;
    }
}

printProducts($repo, "Before");

$newId = $repo->create("Energy Bar", 2.99, 12);
echo "Created product #{$newId}" . PHP_EOL;
printProducts($repo, "After create");

$repo->updateQuantity($newId, 5);
printProducts($repo, "After updateQuantity(5)");

$repo->delete($newId);
printProducts($repo, "After delete");
