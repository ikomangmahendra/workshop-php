# Session 17 — Reference notes

Verified with a cookie jar across multiple requests (simulating one visitor's
session):

- Adding product #1 (qty 2), then again (qty 3), results in quantity **5**,
  not two separate lines
- Adding product #4 (qty 1) alongside it: total correctly computed as
  `5 x $1.50 + 1 x $3.25 = $10.75`
- Updating a quantity to `0` removes that line entirely
- Removing the last item shows "Your cart is empty" again

The cart survives across requests because it's real PHP session state
(`$_SESSION['cart']`), not anything client-side - this is why `session_start()`
had to move to the very top of `public/index.php`, before even the
static-file check.
