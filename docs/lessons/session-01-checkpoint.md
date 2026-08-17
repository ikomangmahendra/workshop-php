# Session 1 — Reference notes

Expected output of `php playground/session-01.php`:

```
USB Cable: $4.99 x 10 = $49.90
Wireless Mouse: $19.99 x 3 = $59.97
```

Note everything is `public` right now — any code anywhere can reach in and
do `$cable->price = -50;`. That's the problem Session 2 (encapsulation)
fixes.
