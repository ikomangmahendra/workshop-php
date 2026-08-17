<?php

namespace App\Controllers;

use App\Core\View;
use App\Database\Connection;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Product;
use App\Exceptions\InvalidPriceException;
use App\Exceptions\InvalidQuantityException;

class ProductController
{
    private ProductRepository $products;
    private CategoryRepository $categories;

    public function __construct()
    {
        $this->products = new ProductRepository(Connection::get());
        $this->categories = new CategoryRepository(Connection::get());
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

    // TODO: createForm(): void
    // TODO: store(): void
    // TODO: editForm(): void
    // TODO: update(): void
    // TODO: destroy(): void
    // TODO: private validate(array $input): array
}
