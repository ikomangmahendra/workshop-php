# Session 21 — Validation & UX Polish Pass

## Goal

Go back through everything built in Phase 4 and tighten the rough edges:
the "one error at a time" validation limitation from Session 16, silent bad
input, and inconsistent styling. No new features this session.

## Concepts

**Fixing the "one error at a time" problem.** Session 16 accepted showing
only the *first* validation error because `Product`'s constructor throws on
the first bad field it hits. Fix it by testing price and quantity
*independently*, each against a safe placeholder for the other field, so
both can fail and both get reported together:

```php
private function validate(array $input): array
{
    $errors = [];
    $name = trim($input['name'] ?? '');

    if ($name === '') {
        $errors['name'] = 'Name is required.';
    }

    $price = $input['price'] ?? '';
    if (!is_numeric($price)) {
        $errors['price'] = 'Price must be a number.';
    } else {
        try {
            new Product('placeholder', (float) $price, 0);
        } catch (InvalidPriceException $e) {
            $errors['price'] = $e->getMessage();
        }
    }

    $quantity = $input['quantity'] ?? '';
    if (!is_numeric($quantity)) {
        $errors['quantity'] = 'Quantity must be a number.';
    } else {
        try {
            new Product('placeholder', 0, (int) $quantity);
        } catch (InvalidQuantityException $e) {
            $errors['quantity'] = $e->getMessage();
        }
    }

    return $errors;
}
```

Testing `price` with a dummy `quantity` of `0` (and vice versa) isolates
each field's validation from the other, while still reusing `Product`'s
actual rules instead of duplicating them.

**Silent bad input** is a related, separate bug: `(float) "abc"` is `0.0` -
no error, no warning, just a wrong number silently accepted. The
`is_numeric()` checks above catch this *before* the cast happens.

**A Tailwind recipe sheet** — this was the original plan back when this
course was designed: teach real utility classes, but keep a cheat sheet of
copyable patterns so you're not redesigning every button from scratch.
Look at what's already repeated across the app (`bg-blue-600 text-white
px-4 py-2 rounded` for primary buttons, similar for danger/secondary) and
write those patterns down once in `docs/tailwind-recipes.md`, then make
sure every button/link across the app actually uses the documented
version consistently (including adding a `hover:` state to each, which
several views are currently missing).

## Exercise

1. Fix `ProductController::validate()` as shown above so multiple field
   errors can show at once.
2. Write `docs/tailwind-recipes.md` with at least: primary button, danger
   button, secondary/neutral button, text input, select, table header row.
   Give each a name and the exact class string.
3. Go through every view in `resources/views/` and make sure buttons/links
   use the recipe classes consistently, including hover states
   (`hover:bg-blue-700` etc. — check what's already there and standardize).
4. Audit every place a database value is echoed into HTML - confirm
   `htmlspecialchars()` is used everywhere (it should already be, from
   Session 15's rule, but this is the checkpoint to actually verify it).
5. Rebuild (`npm run build`) and click through every page: home, about,
   products list, product detail, create/edit forms (including submitting
   invalid data), cart, checkout, receipt. Fix anything that looks
   inconsistent.

## Self-check

- [ ] Submitting the product form with **both** an empty name and a
      negative price shows **both** errors at once
- [ ] Submitting `price=abc` shows "Price must be a number," not a silently
      wrong `$0.00`
- [ ] `docs/tailwind-recipes.md` exists and every button/link in the app
      visibly matches one of its documented patterns
- [ ] Every database value echoed anywhere goes through `htmlspecialchars()`

**Required core scope is fully polished.** Sessions 22-24 are optional
stretch: authentication, roles, and a reports dashboard - build them if you
have time and want to keep going.

Compare against `session-21-end`, then move on to [Session 22](session-22.md)
(optional).
