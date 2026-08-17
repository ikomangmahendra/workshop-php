<?php

namespace App\Controllers;

use App\Core\Cart;
use App\Core\View;
use App\Database\Connection;
use App\Repositories\ProductRepository;

class CartController
{
    private ProductRepository $products;

    public function __construct()
    {
        $this->products = new ProductRepository(Connection::get());
    }

    // TODO: index(): void
    // TODO: add(): void
    // TODO: update(): void
    // TODO: remove(): void
}
