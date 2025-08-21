-- seed.sql
USE mini_shop;

-- categories
INSERT INTO categories (name, slug, description) VALUES
('Electronics', 'electronics', 'Phones, laptops, accessories'),
('Fashion', 'fashion', 'Clothing & accessories');

-- products (use placeholder images initially)
INSERT INTO products (category_id, name, slug, description, price, stock, image) VALUES
(1, 'Wireless Earbuds', 'wireless-earbuds', 'BT 5.3, noise reduction', 29.99, 120, 'default.png'),
(1, 'Laptop Sleeve 15"', 'laptop-sleeve-15', 'Water-resistant neoprene', 14.50, 80, 'default.png'),
(2, 'Classic T-Shirt', 'classic-t-shirt', '100% cotton, unisex', 9.99, 200, 'default.png'),
(2, 'Sports Cap', 'sports-cap', 'Adjustable, breathable', 7.50, 150, 'default.png');

-- create a normal user (set a strong password later via the app)
INSERT INTO users (name, email, password_hash, role) VALUES
('Demo User', 'user@example.com', '$2y$10$abcdefghijklmnopqrstuvABCDE12f3gHIJKLmnopqrsTUV/1wxyz', 'user');

-- NOTE: The above hash is a placeholder. After we add registration/login,
--       either re-register this user or update the password using PHP’s password_hash().
