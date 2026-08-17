# Session 6 — Exceptions & Error Handling

## Goal

Replace the silent clamping in `Product::setPrice()`/`setQuantity()` (from
Session 2 — remember the `// for now` comment?) with proper exceptions. This
closes out Phase 1.

## Concepts

**Silently clamping is a bug generator.** If `setPrice(-10)` quietly becomes
`0`, a real mistake (a typo, a bad calculation elsewhere) gets hidden instead
of surfaced. The caller has no idea anything went wrong.

**Exceptions** let a method refuse to do its job and say exactly why:

```php
public function setPrice(float $price): void
{
    if ($price < 0) {
        throw new \InvalidArgumentException("Price cannot be negative, got {$price}");
    }
    $this->price = $price;
}
```

`throw` immediately stops normal execution and hands control to the nearest
matching `catch` block, up the call stack:

```php
try {
    $product->setPrice(-10);
} catch (\InvalidArgumentException $e) {
    echo "Couldn't set price: " . $e->getMessage() . PHP_EOL;
}
```

**Custom exception classes** let calling code catch *specific* problems
differently, instead of every error looking the same:

```php
namespace App\Exceptions;

class InvalidPriceException extends \InvalidArgumentException
{
}
```

Because it `extends \InvalidArgumentException`, a `catch (\InvalidArgumentException $e)` still
catches it too (a subclass satisfies a `catch` for any of its ancestors) —
but you can also catch `InvalidPriceException` specifically when you need to
react differently to a bad price vs. a bad quantity.

`finally` runs no matter what happened — useful for cleanup:

```php
try {
    // ...
} catch (\Exception $e) {
    // handle it
} finally {
    echo "Attempt finished." . PHP_EOL; // always runs
}
```

## Exercise

1. Create `src/Exceptions/InvalidPriceException.php` and
   `src/Exceptions/InvalidQuantityException.php`, both `namespace
   App\Exceptions;`, both extending `\InvalidArgumentException`.
2. Change `Product::setPrice()` to `throw new InvalidPriceException(...)`
   instead of clamping when the price is negative. Same for `setQuantity()`
   with `InvalidQuantityException`.
3. Since the constructor already calls `setPrice()`/`setQuantity()`,
   constructing `new Product("Bad", -5, 10)` should now throw too — no
   extra code needed there.
4. In `playground/session-06.php`, demonstrate:
   - Constructing a valid product normally
   - Trying to construct one with a negative price, caught with a specific
     `catch (InvalidPriceException $e)`
   - Trying `setQuantity(-3)` on a valid product, caught the same way
   - A `finally` block that always prints something, whether or not an
     exception was thrown
5. **Retire `playground/session-02.php`.** It specifically demonstrated the
   *old* clamping behavior (`setPrice(-10)` → `0`), which no longer exists.
   Its working version stays on the `session-02-end` branch if you want to
   look back at it.

## Self-check

- [ ] `setPrice()`/`setQuantity()` throw instead of clamping
- [ ] `new Product("Bad", -5, 10)` throws `InvalidPriceException` without any
      extra code in the constructor
- [ ] Your `playground/session-06.php` catches `InvalidPriceException` and
      `InvalidQuantityException` specifically (not just a generic
      `\Exception`), and includes a `finally` block
- [ ] You can explain why `InvalidPriceException extends
      \InvalidArgumentException` lets both a specific and a general `catch`
      block match the same thrown exception

**Phase 1 complete.** `Product` and friends are now solid OOP: encapsulated,
inheritable, contract-driven, namespaced, and fail loudly instead of
silently. Phase 2 (Sessions 7–10) puts this data in a real database.

Compare against `session-06-end`, then move on to
[Session 7](session-07.md).
