# Session 3 — Inheritance & Polymorphism

## Goal

Model a `PerishableProduct` (like milk or bread) that's a `Product`, plus a
few extra rules, without copy-pasting `Product`'s code.

## Concepts

**Inheritance**: a class can `extends` another class, gaining all of its
public/protected properties and methods, and adding its own.

```php
class PerishableProduct extends Product
{
    public function __construct(
        string $name,
        float $price,
        int $quantity,
        private string $expiryDate, // e.g. "2026-09-01"
    ) {
        parent::__construct($name, $price, $quantity);
    }

    public function getExpiryDate(): string
    {
        return $this->expiryDate;
    }
}
```

- `extends Product` means `PerishableProduct` **is a** `Product` — anywhere
  code expects a `Product`, a `PerishableProduct` works too
- `parent::__construct(...)` calls the parent class's constructor, so you
  don't re-write the name/price/quantity setup logic
- Note: `Product`'s properties are `private`, not `protected` — a subclass
  *cannot* touch a private property directly, only through the parent's
  public getters/setters. That's intentional; it's what encapsulation means.

**Method overriding & polymorphism**: a subclass can redefine a method it
inherited, and calling code doesn't need to know which version runs:

```php
class PerishableProduct extends Product
{
    // ...

    public function describe(): string
    {
        $base = parent::describe(); // reuse the parent's version...
        return "{$base} (expires {$this->expiryDate})"; // ...then extend it
    }
}
```

If you have an array of mixed `Product` and `PerishableProduct` objects and
call `->describe()` on each, each object runs *its own* version. That's
**polymorphism** — "many forms" of the same method call.

## Exercise

1. Create `src/PerishableProduct.php` extending `Product` as shown above.
2. Override `describe()` to append `" (expires {expiryDate})"` to the
   parent's output.
3. In `playground/session-03.php`, build an array containing both `Product`
   and `PerishableProduct` objects, loop over it, and call `describe()` on
   each — notice you don't need an `if` to check which type each one is.

## Self-check

- [ ] `PerishableProduct` reuses `Product`'s constructor via `parent::__construct()`
- [ ] `PerishableProduct::describe()` includes the expiry date, plus
      everything the base `describe()` already produced
- [ ] Looping over a mixed array and calling `->describe()` "just works" for
      both types without any type checks

Compare against `session-03-end`, then move on to [Session 4](session-04.md).
