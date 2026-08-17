# Session 10 — Reference notes

Verified output of `php playground/session-10.php` (against Session 8's seed
data, products 1-8 already present):

```
Before:
  #1 Bottled Water - qty 40
  ... (8 products)
Created product #9
After create:
  ... (9 products, #9 Energy Bar - qty 12)
After updateQuantity(5):
  ... (#9 Energy Bar - qty 5)
After delete:
  ... (back to 8 products, #9 gone)
```

Your exact ids/counts will differ depending on what you've already inserted
in earlier sessions - the important part is the *sequence* (9 products after
create, quantity updated correctly, gone after delete).

**Phase 2 is done.** From here on, all product data access goes through
`ProductRepository`, never raw `$pdo->query()` calls scattered around.
