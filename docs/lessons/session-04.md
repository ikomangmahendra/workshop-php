# Session 4 — Interfaces & Abstract Classes

## Goal

Learn two more ways to share structure across classes: **interfaces**
(a pure contract, no implementation) and **abstract classes** (a partial
implementation that subclasses complete).

## Concepts

**Interface** — a promise that a class implements certain methods, with no
implementation of its own:

```php
interface Discountable
{
    public function applyDiscount(float $percent): float;
}

class Product implements Discountable
{
    // ...
    public function applyDiscount(float $percent): float
    {
        return $this->getPrice() * (1 - $percent / 100);
    }
}
```

Any code that receives "something `Discountable`" can call
`applyDiscount()` without caring what concrete class it actually is. A class
can `implements` multiple interfaces (unlike `extends`, which only allows
one parent).

**Abstract class** — like a regular class, but it can declare methods with
**no body** (`abstract public function foo(): string;`) that subclasses are
*required* to implement, while still providing real, shared implementation
for other methods:

```php
abstract class Sellable
{
    abstract public function getQuantity(): int;
    abstract public function getDisplayPrice(): string;

    public function isInStock(): bool
    {
        return $this->getQuantity() > 0;
    }
}
```

You can't `new Sellable()` — it's incomplete by design. But any subclass
that implements `getQuantity()` and `getDisplayPrice()` gets `isInStock()`
for free, because it's built on top of those two abstract methods.

**Interface vs. abstract class, in one line**: an interface says *what* a
class can do with zero implementation; an abstract class says *what plus
some of how*, sharing real code between subclasses.

## Exercise

1. Create `src/Sellable.php` with the `abstract class Sellable` shown above.
2. Change `Product` to `class Product extends Sellable` and add
   `getDisplayPrice(): string` (e.g. `"$4.99"`, reuse `number_format()`).
   `Product` already has `getQuantity()`, so `isInStock()` comes for free.
3. Create `src/Discountable.php` with the `Discountable` interface shown
   above.
4. Make `Product implements Discountable` with the `applyDiscount()` method
   shown above (it should **return** the discounted price, not mutate the
   product's stored price).
5. In `PerishableProduct`, **override** `applyDiscount()` so perishables
   always get an *extra* flat 10% off on top of whatever `$percent` is
   passed in (e.g. a 20%-off perishable item effectively becomes 28% off:
   `1 - (1 - 0.20) * (1 - 0.10)`).
6. In `playground/session-04.php`, loop over a mixed array of products and
   print each one's `isInStock()`, `getDisplayPrice()`, and the result of
   `applyDiscount(20)`.

## Self-check

- [ ] `new Sellable()` is a fatal error (abstract classes can't be instantiated) — confirm this, then remove the line
- [ ] `Product` and `PerishableProduct` both report correct `isInStock()`
      without either class writing that method itself
- [ ] `applyDiscount(20)` on a plain `Product` gives a 20% discount
- [ ] `applyDiscount(20)` on a `PerishableProduct` gives the *extra* 10%
      stacked discount

Compare against `session-04-end`, then move on to [Session 5](session-05.md).
