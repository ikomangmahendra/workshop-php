<?php

class Product
{
    public string $name;
    public float $price;
    public int $quantity;

    public function getTotalValue(): float
    {
        return $this->price * $this->quantity;
    }

    public function describe(): string
    {
        $price = number_format($this->price, 2);
        $total = number_format($this->getTotalValue(), 2);

        return "{$this->name}: \${$price} x {$this->quantity} = \${$total}";
    }
}
