<?php

namespace App;

interface Discountable
{
    public function applyDiscount(float $percent): float;
}
