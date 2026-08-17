<?php

namespace App\Core;

use App\Repositories\ProductRepository;

class Cart
{
    public static function add(int $productId, int $quantity = 1): void
    {
        $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $quantity;
    }

    public static function updateQuantity(int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            self::remove($productId);
            return;
        }

        $_SESSION['cart'][$productId] = $quantity;
    }

    public static function remove(int $productId): void
    {
        unset($_SESSION['cart'][$productId]);
    }

    public static function items(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }

    public static function summary(ProductRepository $products): array
    {
        $items = [];
        $total = 0.0;

        foreach (self::items() as $productId => $quantity) {
            $product = $products->find($productId);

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

        return ['items' => $items, 'total' => $total];
    }
}
