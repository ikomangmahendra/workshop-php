<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Database\Connection;
use App\Repositories\UserRepository;

[$script, $username, $password] = $argv;

$users = new UserRepository(Connection::get());
$users->create($username, password_hash($password, PASSWORD_DEFAULT));

echo "User '{$username}' created." . PHP_EOL;
