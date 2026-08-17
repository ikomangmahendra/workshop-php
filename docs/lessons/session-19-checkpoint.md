# Session 19 — Reference notes

Verified against real MariaDB:

- Buying 2 Chocolate Bars (starting stock 4) → stock correctly becomes **2**
- Attempting to buy 10 Pens (starting stock 3) → checkout rejected with
  "Not enough stock for Pen (only 3 left)." — Pen's stock stayed at **3**,
  and no extra `sales` row was created for the rejected attempt
- `/products` now shows "Low stock (2)" and "Low stock (3)" for those two
  products, in red

The stock check runs entirely before any database write for the sale - a
rejected checkout leaves the database exactly as it was.
