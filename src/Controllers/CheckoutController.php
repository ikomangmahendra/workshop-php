<?php

namespace App\Controllers;

use App\Core\Cart;
use App\Core\View;
use App\Database\Connection;
use App\Repositories\ProductRepository;
use App\Repositories\SaleRepository;

class CheckoutController
{
    private ProductRepository $products;
    private SaleRepository $sales;

    public function __construct()
    {
        $this->products = new ProductRepository(Connection::get());
        $this->sales = new SaleRepository(Connection::get());
    }

    // TODO: show(): void
    // TODO: process(): void
    // TODO: complete(): void
}
