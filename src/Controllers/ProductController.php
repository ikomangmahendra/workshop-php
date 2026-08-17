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

    public function index(): void
    {
        echo View::render('products/index', [
            'products' => $this->products->allWithCategoryNames(),
        ]);
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->products->find($id);

        if ($product === null) {
            http_response_code(404);
            echo View::render('products/not-found');
            return;
        }

        echo View::render('products/show', ['product' => $product]);
    }
}
