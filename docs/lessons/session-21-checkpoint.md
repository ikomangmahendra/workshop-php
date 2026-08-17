# Session 21 — Reference notes

Verified:

- Submitting the product form with both an empty name **and** a negative
  price now shows **both** errors simultaneously (previously only the first
  one)
- Submitting `price=abc` shows "Price must be a number." instead of
  silently saving `$0.00`
- `docs/tailwind-recipes.md` documents every button/link/form/table pattern
  used in the app; every view was audited and updated to match, including
  adding missing `hover:` states across all buttons
- Audited every view for `htmlspecialchars()` usage on database values -
  all clear, nothing missed
- Smoke-tested every page after the polish pass: `/`, `/about`, `/products`,
  `/product?id=1`, `/cart` all 200; `/checkout` correctly 302s to `/cart`
  when empty

**The required core scope is fully polished and complete.** Everything from
here (Sessions 22-24) is optional.
