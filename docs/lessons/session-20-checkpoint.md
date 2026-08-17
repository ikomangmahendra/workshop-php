# Session 20 — Reference notes

Verified against real sales data:

- `/checkout/complete?sale_id=2` shows "Sale #2", the correct line items
  (e.g. Chocolate Bar), and the correct total ($5.50)
- `/checkout/complete?sale_id=99999` (nonexistent) returns 404 via
  `checkout/not-found`, no PHP error
- Compiled CSS contains `@media print{.print\:hidden{display:none}}` -
  confirms the nav/footer will actually disappear in print preview

`checkout/complete.php` is gone, replaced by `checkout/receipt.php` (real
data) and `checkout/not-found.php` (the 404 case) - same "retire the
superseded view" pattern from Sessions 5 and 6.

**Phase 4 is done. The required core scope of the POS app is complete**:
catalog (read + write), cart, checkout, inventory decrement, and a
printable receipt, all working together end-to-end against a real
database. Session 21 polishes what's here; Sessions 22-24 are optional
stretch features (auth, roles, reports).
