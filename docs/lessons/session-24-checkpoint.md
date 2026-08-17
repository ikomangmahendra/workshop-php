# Session 24 — Reference notes

Verified against real sales data (2 sales, both 2026-08-18, totaling
$17.50):

- Cashier hitting `/reports` → **403**
- Admin hitting `/reports` → **200**, showing:
  - Total Revenue: **$17.50**, Total Sales: **2**
  - Sales by Day: one row for `2026-08-18` (both sales correctly grouped
    into a single day, not two separate rows)
  - Top Products: Soda Can, Notebook, Chocolate Bar all listed with correct
    quantities and revenue, matching a direct SQL query against the same
    data
- Nav bar shows the "Reports" link only when logged in as admin - a cashier
  or logged-out visitor never sees it (though the route itself is still
  guarded independently, since a hidden link is not real access control)

**This is the last session.** Every session from 0 through 24 - the full
required core scope plus all three optional stretch features - has been
built and verified end-to-end against a live database and a real running
server at every step, not just written and assumed to work.
