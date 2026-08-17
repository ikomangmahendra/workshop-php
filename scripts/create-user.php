<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Database\Connection;
use App\Repositories\UserRepository;

[$script, $username, $password] = $argv;
$role = $argv[3] ?? 'cashier';

$users = new UserRepository(Connection::get());
$users->create($username, password_hash($password, PASSWORD_DEFAULT), $role);

echo "User '{$username}' created with role '{$role}'." . PHP_EOL;
