<?php

interface Discountable
{
    public function applyDiscount(float $percent): float;
}
