<?php

namespace App\Core;

use App\Repositories\ProductRepository;

class Cart
{
    // TODO: static summary(ProductRepository $products): array
    //       ['items' => [...], 'total' => float], same shape CartController::index() builds today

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
}
