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

    public function show(): void
    {
        if (empty(Cart::items())) {
            header('Location: /cart');
            return;
        }

        echo View::render('checkout/show', Cart::summary($this->products));
    }

    public function process(): void
    {
        if (empty(Cart::items())) {
            header('Location: /cart');
            return;
        }

        $summary = Cart::summary($this->products);

        // TODO: before creating the sale, loop $summary['items'] and check
        // each item's quantity against $item['product']['quantity']; if any
        // exceeds stock, render checkout/show again with an 'error' and return

        $saleId = $this->sales->create($summary['total']);

        foreach ($summary['items'] as $item) {
            $this->sales->addItem(
                $saleId,
                $item['product']['id'],
                $item['quantity'],
                $item['product']['price'],
            );
            // TODO: decrement stock for this product
        }

        Cart::clear();

        header("Location: /checkout/complete?sale_id={$saleId}");
    }

    public function complete(): void
    {
        $saleId = (int) ($_GET['sale_id'] ?? 0);

        echo View::render('checkout/complete', ['saleId' => $saleId]);
    }
}
