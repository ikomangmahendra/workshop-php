# Tailwind Recipe Sheet

Copyable class combinations used consistently across the app. When building
a new screen, reach for one of these rather than inventing a new one-off
style.

## Buttons

| Recipe | Classes |
|---|---|
| Primary (main action) | `bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded` |
| Confirm / success | `bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded` |
| Danger (delete) | `bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded` |
| Secondary / neutral | `bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded` |
| Secondary, small (inline in a table) | `bg-gray-200 hover:bg-gray-300 px-2 py-1 rounded text-sm` |

## Links

| Recipe | Classes |
|---|---|
| Normal text link | `text-blue-600 hover:underline` |
| Danger text link (e.g. inline delete) | `text-red-600 hover:underline` |
| Nav bar link | `hover:underline` (color comes from the `<nav>`'s own text color) |

## Forms

| Recipe | Classes |
|---|---|
| Text/number/date input | `border rounded px-2 py-1 w-full` |
| Small inline number input | `border rounded px-2 py-1 w-16` (or `w-20`) |
| Select | `border rounded px-2 py-1 w-full` |
| Field label | `block font-semibold` |
| Field error message | `text-red-600 text-sm` |

## Feedback

| Recipe | Classes |
|---|---|
| Error banner (page-level) | `bg-red-100 text-red-700 px-4 py-2 rounded mb-4` |

## Tables

| Recipe | Classes |
|---|---|
| Table | `w-full text-left border-collapse` |
| Header row | `border-b border-gray-300` (on `<tr>`, inside `<thead>`) |
| Header/body cell | `py-2 pr-4` (omit `pr-4` on the last column) |
| Body row | `border-b border-gray-100` |

## Print

Add `print:hidden` to any element that should disappear when the page is
printed (used on the nav bar and footer, see `layout.php`).
