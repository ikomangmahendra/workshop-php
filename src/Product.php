<?php

namespace App;

use App\Exceptions\InvalidPriceException;
use App\Exceptions\InvalidQuantityException;

class Product extends Sellable implements Discountable
{
    public function __construct(
        private string $name,
        private float $price,
        private int $quantity,
    ) {
        $this->setPrice($price);
        $this->setQuantity($quantity);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setPrice(float $price): void
    {
        if ($price < 0) {
            throw new InvalidPriceException("Price cannot be negative, got {$price}");
        }

        $this->price = $price;
    }

    public function setQuantity(int $quantity): void
    {
        if ($quantity < 0) {
            throw new InvalidQuantityException("Quantity cannot be negative, got {$quantity}");
        }

        $this->quantity = $quantity;
    }

    public function getTotalValue(): float
    {
        return $this->getPrice() * $this->getQuantity();
    }

    public function describe(): string
    {
        $price = number_format($this->getPrice(), 2);
        $total = number_format($this->getTotalValue(), 2);

        return "{$this->getName()}: \${$price} x {$this->getQuantity()} = \${$total}";
    }

    public function getDisplayPrice(): string
    {
        return '$' . number_format($this->getPrice(), 2);
    }

    public function applyDiscount(float $percent): float
    {
        return $this->getPrice() * (1 - $percent / 100);
    }
}
