<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Product;
use App\Exceptions\InvalidPriceException;
use App\Exceptions\InvalidQuantityException;

$cable = new Product("USB Cable", 4.99, 10);
echo $cable->describe() . PHP_EOL;

try {
    $bad = new Product("Broken", -5, 10);
} catch (InvalidPriceException $e) {
    echo "Couldn't create product: " . $e->getMessage() . PHP_EOL;
} finally {
    echo "Finished trying to construct the bad product." . PHP_EOL;
}

try {
    $cable->setQuantity(-3);
} catch (InvalidQuantityException $e) {
    echo "Couldn't update quantity: " . $e->getMessage() . PHP_EOL;
} finally {
    echo "Finished trying to update quantity." . PHP_EOL;
}

echo "Cable quantity is still: " . $cable->getQuantity() . PHP_EOL;
