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
        $items = [];
        $total = 0.0;

        foreach (Cart::items() as $productId => $quantity) {
            $product = $this->products->find($productId);

            if ($product === null) {
                continue;
            }

            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        echo View::render('cart/index', ['items' => $items, 'total' => $total]);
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
