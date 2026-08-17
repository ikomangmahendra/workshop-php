# Session 9 — Reference notes

Verified output of `php playground/session-09.php` (against the Session 8
seed data, before the `Household` insert):

```
Products in Snacks:
- Potato Chips: $3.25
- Chocolate Bar: $2.75
- Sandwich: $4.50
New category id: 4
```

`New category id` will match whatever the next auto-increment value is in
*your* database — it depends on how many categories you already had.

The commented-out concatenated query at the bottom is there so you have the
"never do this" version right next to the safe version — don't uncomment
and run it.
