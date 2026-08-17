<?php

require __DIR__ . '/../src/Product.php';

$cable = new Product();
$cable->name = "USB Cable";
$cable->price = 4.99;
$cable->quantity = 10;

$mouse = new Product();
$mouse->name = "Wireless Mouse";
$mouse->price = 19.99;
$mouse->quantity = 3;

echo $cable->describe() . PHP_EOL;
echo $mouse->describe() . PHP_EOL;
