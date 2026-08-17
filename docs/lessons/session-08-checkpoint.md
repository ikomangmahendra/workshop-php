# Session 8 — Reference notes

`database/seed.sql` loads 3 categories and 8 products (verified against
MariaDB). Expected results for the practice queries:

**Low stock (`quantity < 5`)**:
```
name            quantity
Chocolate Bar   4
Pen             3
```

**Products in "Snacks" (JOIN)**:
```
name            category_name
Potato Chips    Snacks
Chocolate Bar   Snacks
Sandwich        Snacks
```

**Receipt reconstruction**, after manually inserting one `sales` row and
three `sale_items` rows referencing it:
```
name            quantity   unit_price   subtotal
Bottled Water   2          1.50         3.00
Potato Chips    1          3.25         3.25
Pen             1          1.25         1.25
```

If your numbers differ, it's almost certainly because your `seed.sql` has
different sample data - that's fine, the point is that your own queries
against your own data return internally consistent, correct results.
