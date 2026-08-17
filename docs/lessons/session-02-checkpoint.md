# Session 2 — Reference notes

Expected output of `php playground/session-02.php`:

```
USB Cable: $4.99 x 10 = $49.90
Wireless Mouse: $19.99 x 3 = $59.97
Price after setPrice(-10): 0
```

`$cable->price` from outside the class now fails with:
`Error: Cannot access private property Product::$price`
