<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Database\Connection;
use App\Repositories\UserRepository;

[$script, $username, $password] = $argv;
// TODO: read an optional 4th argv for role, default to 'cashier'

$users = new UserRepository(Connection::get());
$users->create($username, password_hash($password, PASSWORD_DEFAULT));
// TODO: pass the role through to create()

echo "User '{$username}' created." . PHP_EOL;
