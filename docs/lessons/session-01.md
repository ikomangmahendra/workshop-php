# Session 1 — Classes & Objects

## Goal

Understand what a class and an object actually are, and write your first one.

## Concepts

A **class** is a blueprint. An **object** is a specific thing built from that
blueprint. `Product` (the class) describes "things you can sell"; a specific
object like "USB Cable, $4.99" is one *instance* of `Product`.

```php
class Product
{
    public string $name;
    public float $price;
    public int $quantity;

    public function getTotalValue(): float
    {
        return $this->price * $this->quantity;
    }
}

$cable = new Product();
$cable->name = "USB Cable";
$cable->price = 4.99;
$cable->quantity = 10;

echo $cable->getTotalValue(); // 49.9
```

- `class Product { ... }` defines the blueprint
- `public string $name;` etc. are **properties** — the object's data
- `getTotalValue()` is a **method** — behavior the object can perform
- `$this` inside a method refers to *this particular object*
- `new Product()` creates an **instance** — an actual object in memory

Why bother, instead of just using an associative array like
`['name' => 'USB Cable', 'price' => 4.99]`? Because a class can bundle data
*and* the behavior that belongs with it (`getTotalValue()`), and — as you'll
see over the next few sessions — control how that data can be changed at all.

## Exercise

Open `src/Product.php`. It has the class skeleton with `// TODO` comments.
Fill in:

1. Properties: `name` (string), `price` (float), `quantity` (int)
2. A method `getTotalValue(): float` returning `price * quantity`
3. A method `describe(): string` returning something like
   `"USB Cable: $4.99 x 10 = $49.90"` (use `number_format()` for the money
   formatting)

Then open `playground/session-01.php` and create two or three `Product`
objects, set their properties, and echo the result of `describe()` for each.

Run it:

```bash
php playground/session-01.php
```

## Self-check

- [ ] `php playground/session-01.php` runs with no errors
- [ ] Each product's `describe()` output shows the correct name, formatted
      price, quantity, and correctly calculated total
- [ ] You can explain, in your own words, the difference between the
      `Product` *class* and a `Product` *object*

Compare against `session-01-end` if you get stuck, then move on to
[Session 2](session-02.md).
