# Session 16 — Product Catalog: Write

## Goal

Add create, edit, and delete for products, with real server-side
validation - reusing the exceptions you built back in Session 6.

## Concepts

**Forms and routes**: a create/edit form is a `GET` (show the empty/filled
form) paired with a `POST` (handle the submission) to a *different* route:

```php
$router->get('/products/create', [$productController, 'createForm']);
$router->post('/products/create', [$productController, 'store']);

$router->get('/product/edit', [$productController, 'editForm']);
$router->post('/product/edit', [$productController, 'update']);

$router->post('/product/delete', [$productController, 'destroy']);
```

Note `post()` needs adding to `Router` if you haven't already - Session 11
defined it but you may not have used it yet.

**Reusing Session 6's validation**: rather than re-inventing "is this price
valid," construct a domain `Product` object purely to run its constructor's
validation, and catch what it throws:

```php
use App\Product;
use App\Exceptions\InvalidPriceException;
use App\Exceptions\InvalidQuantityException;

private function validate(array $input): array
{
    $errors = [];
    $name = trim($input['name'] ?? '');

    if ($name === '') {
        $errors['name'] = 'Name is required.';
    }

    try {
        new Product($name !== '' ? $name : 'placeholder', (float) ($input['price'] ?? 0), (int) ($input['quantity'] ?? 0));
    } catch (InvalidPriceException $e) {
        $errors['price'] = $e->getMessage();
    } catch (InvalidQuantityException $e) {
        $errors['quantity'] = $e->getMessage();
    }

    return $errors;
}
```

**A known limitation, on purpose**: because `Product`'s constructor throws
on the *first* problem it hits, if both price and quantity are invalid,
you'll only see one error at a time - fix it, resubmit, see the next. That's
an acceptable trade-off for now; Session 21 (the polish pass) is exactly
where this kind of UX gets tightened up across the whole app.

**Redirect after a successful write** — always redirect after a `POST` that
changes data, rather than rendering a page directly. This avoids the
"resubmit form?" warning if the user refreshes:

```php
header('Location: /products');
```

**One form template for both create and edit** — `products/form.php` takes
an optional `$product` (null for create, filled in for edit) and reuses the
same fields either way.

## Exercise

1. Add `post(string $path, callable $handler)` to `Router` if it's not
   already implemented (it was defined in Session 11's lesson, confirm it's
   actually there).
2. Create `src/Repositories/CategoryRepository.php` with an `all(): array`
   method (all categories, for populating a dropdown).
3. Add `ProductRepository::update(int $id, string $name, float $price, int $quantity, ?string $expiryDate, ?int $categoryId): void`.
4. Add these methods to `ProductController`: `createForm()`, `store()`,
   `editForm()`, `update()`, `destroy()`, and a private `validate()` as
   shown above.
5. Create `resources/views/products/form.php` - one form for both create
   and edit, showing field-level errors, with a hidden `id` field when
   editing.
6. Add "Add Product" (linking to `/products/create`) above the table in
   `products/index.php`, and "Edit"/"Delete" actions on `products/show.php`
   (delete as its own small `<form method="post" action="/product/delete">`
   with a hidden `id` field).
7. Register all five new routes in `public/index.php`.

## Self-check

- [ ] Submitting the create form with a valid product adds it and redirects
      to `/products`, where it now appears
- [ ] Submitting with an empty name re-shows the form with a "Name is
      required" error and your other entered values preserved
- [ ] Submitting with a negative price re-shows the form with the price
      error from `InvalidPriceException`
- [ ] Editing an existing product pre-fills the form, and saving updates the
      same row (not a new one)
- [ ] Deleting a product removes it and redirects to `/products`

Compare against `session-16-end`, then move on to [Session 17](session-17.md).
