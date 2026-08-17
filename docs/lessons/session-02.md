# Session 2 — Constructors & Encapsulation

## Goal

Stop letting outside code set a `Product`'s price to `-50`. Learn
constructors, visibility, and getters/setters.

## Concepts

**Constructor**: a special method called automatically when you `new` an
object. PHP lets you declare *and* assign properties in one place using
**constructor property promotion**:

```php
class Product
{
    public function __construct(
        private string $name,
        private float $price,
        private int $quantity,
    ) {}
}

$cable = new Product("USB Cable", 4.99, 10);
```

That constructor is equivalent to manually declaring three `private`
properties and assigning each one from the matching constructor argument —
PHP just lets you skip the boilerplate.

**Visibility**:
- `public` — accessible from anywhere
- `private` — accessible only from inside the class itself
- `protected` — accessible from inside the class and its subclasses (more on
  this in Session 3)

Once `$price` is `private`, `$cable->price` from outside the class is a
fatal error. Outside code has to go through methods you define — this is
**encapsulation**: the class controls how its own data can be read or
changed.

**Getters and setters**:

```php
public function getPrice(): float
{
    return $this->price;
}

public function setPrice(float $price): void
{
    if ($price < 0) {
        $price = 0; // for now - Session 6 makes this throw instead
    }
    $this->price = $price;
}
```

A getter just reads the value. A setter can *validate* before accepting a
new value — which is the whole point of making the property private in the
first place.

## Exercise

Rewrite `src/Product.php`:

1. Make `name`, `price`, and `quantity` `private`, set via constructor
   property promotion
2. Add `getName()`, `getPrice()`, `getQuantity()` getters
3. Add `setPrice()` and `setQuantity()` setters that reject negative values
   (clamp to `0` for now — see the `// for now` note above, we'll do this
   properly with exceptions in Session 6)
4. Update `getTotalValue()` and `describe()` to use `$this->getPrice()` /
   `$this->getQuantity()` instead of reaching at the properties directly
5. Update `playground/session-02.php` to construct products via the
   constructor instead of setting properties after the fact, and try calling
   `setPrice(-10)` on one to confirm it gets clamped to `0`

## Self-check

- [ ] `$product->price` from outside the class now causes a fatal error
      (try it and see the error, then remove that line)
- [ ] Products are built via `new Product("Name", price, qty)`
- [ ] `setPrice(-10)` results in `getPrice()` returning `0`, not `-10`
- [ ] `describe()` still produces correct output

Compare against `session-02-end`, then move on to [Session 3](session-03.md).
