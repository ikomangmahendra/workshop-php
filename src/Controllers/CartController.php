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

    public function index(): void
    {
        echo View::render('cart/index', Cart::summary($this->products));
    }

    public function add(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

        Cart::add($productId, $quantity);

        header('Location: /cart');
    }

    public function update(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);

        Cart::updateQuantity($productId, $quantity);

        header('Location: /cart');
    }

    public function remove(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);

        Cart::remove($productId);

        header('Location: /cart');
    }
}
