<?php
// Session 0: quick proof that PHP can talk to your database.
// This is intentionally simple - proper PDO usage (prepared statements,
// error handling, wrapping this in a class) is taught in Session 9.
//
// Edit the values below to match your local Laragon setup (MariaDB by
// default - check Laragon's database panel / HeidiSQL for your actual
// root password, it isn't always empty).

$host = '127.0.0.1';
$db   = 'pos_app';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", $user, $pass);
    echo "Connected successfully to {$db}!" . PHP_EOL;
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . PHP_EOL;
}
