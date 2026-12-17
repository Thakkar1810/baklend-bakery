-- ============================================================
-- Baklend Bakery - Database Setup
-- Import this file in phpMyAdmin (WAMP) to create everything.
-- ============================================================

CREATE DATABASE IF NOT EXISTS baklend_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE baklend_db;

-- ---------- USERS (customers) ----------
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------- ADMIN ----------
CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Default admin login -> username: admin  |  password: admin123
INSERT INTO admin (username, password) VALUES ('admin', 'admin123');

-- ---------- PRODUCTS ----------
CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    category VARCHAR(50) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL
);

INSERT INTO products (name, description, price, stock, category, image) VALUES
('White Bread Loaf', 'Soft and fluffy everyday white bread, baked fresh every morning.', 45.00, 40, 'Breads', 'bread.jpg'),
('Soft Dinner Buns (Pack of 6)', 'Light, fluffy buns perfect for burgers or dinner rolls.', 60.00, 35, 'Breads', 'bun.jpg'),
('Chocolate Truffle Cake', 'Rich chocolate sponge layered with truffle cream, 500g.', 450.00, 15, 'Cakes', 'cake.jpg'),
('Butter Cookies', 'Crisp, melt-in-the-mouth butter cookies, 250g pack.', 90.00, 50, 'Cookies', 'biscuit.jpg'),
('Marie Biscuits', 'Classic light and crunchy tea-time biscuits, 200g pack.', 40.00, 60, 'Cookies', 'biscuits.jpg'),
('Cream Puff Pastry', 'Flaky pastry filled with sweet cream, sold per piece.', 35.00, 25, 'Pastries', 'bun.jpg'),
('Veg Puff', 'Golden, flaky puff pastry with a spiced vegetable filling.', 30.00, 30, 'Pastries', 'bun.jpg'),
('Vanilla Cake', 'Soft vanilla sponge cake with buttercream frosting, 500g.', 400.00, 12, 'Cakes', 'cake.jpg');

-- ---------- CART ----------
CREATE TABLE IF NOT EXISTS cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- ---------- ADDRESSES ----------
CREATE TABLE IF NOT EXISTS addresses (
    address_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address_line TEXT NOT NULL,
    city VARCHAR(80) NOT NULL,
    state VARCHAR(80) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- ---------- ORDERS ----------
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    address_id INT DEFAULT NULL,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    order_status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (address_id) REFERENCES addresses(address_id) ON DELETE SET NULL
);

-- ---------- ORDER ITEMS ----------
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);
