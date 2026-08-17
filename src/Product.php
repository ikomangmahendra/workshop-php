<?php

class Product
{
    // TODO: replace this with a constructor using property promotion:
    // private string $name, private float $price, private int $quantity

    // TODO: getName(), getPrice(), getQuantity()

    // TODO: setPrice(float $price): void - clamp negative values to 0
    // TODO: setQuantity(int $quantity): void - clamp negative values to 0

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
