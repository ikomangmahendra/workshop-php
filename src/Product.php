<?php

require_once __DIR__ . '/Sellable.php';
require_once __DIR__ . '/Discountable.php';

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
        $this->price = max(0, $price);
    }

    public function setQuantity(int $quantity): void
    {
        $this->quantity = max(0, $quantity);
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
