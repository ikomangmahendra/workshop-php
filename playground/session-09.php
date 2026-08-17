<?php

require __DIR__ . '/../vendor/autoload.php';

// TODO: connect to pos_app with PDO, ERRMODE_EXCEPTION enabled

// TODO: prepare + execute a SELECT joining products and categories,
//       filtered by category name using a placeholder

// TODO: fetchAll(PDO::FETCH_ASSOC) and print each product's name and price

// TODO: prepare + execute an INSERT adding a new category, print lastInsertId()

// Reference only, do not run:
// $pdo->query("SELECT * FROM products WHERE name = '{$name}'"); // NEVER DO THIS
