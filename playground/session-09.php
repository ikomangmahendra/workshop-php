<?php

require __DIR__ . '/../vendor/autoload.php';

$pdo = new PDO(
    "mysql:host=127.0.0.1;dbname=pos_app;charset=utf8mb4",
    "root",
    "", // adjust to match your own Laragon/MariaDB credentials
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$categoryName = 'Snacks';

$stmt = $pdo->prepare(
    "SELECT products.name, products.price
     FROM products
     JOIN categories ON products.category_id = categories.id
     WHERE categories.name = ?"
);
$stmt->execute([$categoryName]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Products in {$categoryName}:" . PHP_EOL;
foreach ($products as $product) {
    echo "- {$product['name']}: \${$product['price']}" . PHP_EOL;
}

$insert = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
$insert->execute(['Household']);
echo "New category id: " . $pdo->lastInsertId() . PHP_EOL;

// Reference only, do not run - this is the vulnerable version of the SELECT above:
// $pdo->query("SELECT * FROM products WHERE name = '{$name}'"); // NEVER DO THIS
