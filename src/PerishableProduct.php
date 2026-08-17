<?php

require_once __DIR__ . '/Product.php';

class PerishableProduct extends Product
{
    public function __construct(
        string $name,
        float $price,
        int $quantity,
        private string $expiryDate,
    ) {
        parent::__construct($name, $price, $quantity);
    }

    public function getExpiryDate(): string
    {
        return $this->expiryDate;
    }

    public function describe(): string
    {
        return parent::describe() . " (expires {$this->expiryDate})";
    }

    // TODO: override applyDiscount(float $percent): float
    //       stack an extra flat 10% off on top of the parent's discount
}
