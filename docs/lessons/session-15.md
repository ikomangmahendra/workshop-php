# Session 15 — Product Catalog: Read

## Goal

Build the first real feature: a page listing every product, and a detail
page for one product. This is the template every later feature (cart,
checkout, receipt) follows: Controller → Repository → View.

## Concepts

**The request lifecycle, end to end, for this feature**:

1. Browser requests `GET /products`
2. `public/index.php`'s router matches `/products` to
   `[$productController, 'index']`
3. `ProductController::index()` asks `ProductRepository` for the data
4. It passes that data to `View::render('products/index', [...])`
5. The view template loops over the data and outputs HTML
6. The layout wraps it with the shared nav/footer

**Passing data to a view** — `View::render()`'s second argument is an
associative array; `extract()` turns each key into a variable inside the
template:

```php
echo View::render('products/index', ['products' => $products]);
```

```php
<!-- resources/views/products/index.php -->
<?php /** @var array $products */ ?>
<h1>Products</h1>
<ul>
    <?php foreach ($products as $product): ?>
        <li><?= htmlspecialchars($product['name']) ?> - $<?= number_format($product['price'], 2) ?></li>
    <?php endforeach; ?>
</ul>
```

**Always `htmlspecialchars()` data that came from the database (or any user
input) before echoing it into HTML** - a product name containing `<script>`
would otherwise execute in the browser. This is the same category of bug as
SQL injection (Session 9), just for HTML instead of SQL.

**A detail page via query string**: since our router only does exact path
matches (Session 11), `/product?id=5` reads the id from `$_GET['id']`:

```php
public function show(): void
{
    $id = (int) ($_GET['id'] ?? 0);
    $product = $this->products->find($id);

    if ($product === null) {
        http_response_code(404);
        echo View::render('products/not-found');
        return;
    }

    echo View::render('products/show', ['product' => $product]);
}
```

## Exercise

1. Add two methods to `ProductRepository`:
   - `allWithCategoryNames(): array` — all products, `LEFT JOIN`ed with
     `categories` so each row also has `category_name` (`LEFT JOIN`, not
     `JOIN`, because `category_id` can be `NULL`)
   - `find(int $id): ?array` — one product by id, same join, `null` if not
     found
2. Create `src/Controllers/ProductController.php` with `index()` and
   `show()` as shown above. Its constructor should build its own
   `ProductRepository` using `Connection::get()`.
3. Create three views:
   - `resources/views/products/index.php` — a table of all products: name,
     category (or "—" if none), price, quantity, and a "View" link to
     `/product?id={id}`
   - `resources/views/products/show.php` — one product's full details
   - `resources/views/products/not-found.php` — a simple "Product not
     found" message
4. Register routes in `public/index.php`: `GET /products` →
   `[$productController, 'index']`, `GET /product` →
   `[$productController, 'show']`
5. Add a "Products" link to the nav bar in `layout.php`.

## Self-check

- [ ] `/products` lists every product from your seed data, including
      category name where one exists
- [ ] Clicking "View" on a product goes to `/product?id={that id}` and
      shows the correct product's details
- [ ] Visiting `/product?id=99999` (a non-existent id) shows "Product not
      found" with a 404 status, not a PHP error
- [ ] Every place a product's `name` (or any DB value) is echoed into HTML
      goes through `htmlspecialchars()`

Compare against `session-15-end`, then move on to [Session 16](session-16.md).
