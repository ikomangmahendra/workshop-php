<?php

namespace App;

abstract class Sellable
{
    abstract public function getQuantity(): int;

    abstract public function getDisplayPrice(): string;

    public function isInStock(): bool
    {
        return $this->getQuantity() > 0;
    }
}
