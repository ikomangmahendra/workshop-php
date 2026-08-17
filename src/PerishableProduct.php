<?php

require_once __DIR__ . '/Product.php';

class PerishableProduct extends Product
{
    // TODO: constructor taking name, price, quantity, expiryDate
    // - call parent::__construct() for name/price/quantity
    // - store expiryDate in a private property

    // TODO: getExpiryDate(): string

    // TODO: override describe(): string to append " (expires {expiryDate})"
    //       to parent::describe()'s output
}
