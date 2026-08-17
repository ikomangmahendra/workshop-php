-- Sample canteen-store data for the POS app.

INSERT INTO categories (name) VALUES
    ('Drinks'),
    ('Snacks'),
    ('Stationery');

INSERT INTO products (name, price, quantity, expiry_date, category_id) VALUES
    ('Bottled Water', 1.50, 40, NULL, 1),
    ('Soda Can', 2.00, 30, NULL, 1),
    ('Milk Carton', 2.49, 15, '2026-09-01', 1),
    ('Potato Chips', 3.25, 25, NULL, 2),
    ('Chocolate Bar', 2.75, 4, NULL, 2),
    ('Sandwich', 4.50, 8, '2026-08-25', 2),
    ('Notebook', 3.00, 20, NULL, 3),
    ('Pen', 1.25, 3, NULL, 3);
