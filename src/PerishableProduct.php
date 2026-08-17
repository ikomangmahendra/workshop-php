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

    public function applyDiscount(float $percent): float
    {
        $afterBaseDiscount = parent::applyDiscount($percent);
        $extraOff = 0.10;

        return $afterBaseDiscount * (1 - $extraOff);
    }
}
