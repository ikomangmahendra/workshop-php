<?php

namespace App\Controllers;

use App\Core\View;
use App\Database\Connection;
use App\Repositories\ProductRepository;

class ProductController
{
    private ProductRepository $products;

    public function __construct()
    {
        $this->products = new ProductRepository(Connection::get());
    }

    // TODO: index(): void - render products/index with allWithCategoryNames()

    // TODO: show(): void - read $_GET['id'], render products/show or products/not-found
}
