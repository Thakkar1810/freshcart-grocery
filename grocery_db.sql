-- ============================================================
-- FreshCart - Online Grocery Store Database Setup (WAMP)
-- ============================================================

CREATE DATABASE IF NOT EXISTS grocery_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE grocery_db;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin (username, password) VALUES ('admin', 'admin123');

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
('Fresh Red Apples (1 kg)', 'Crisp, juicy Kashmiri red apples packed fresh.', 160.00, 50, 'Fruits', 'apple.jpg'),
('Ripe Bananas (1 Dozen)', 'Naturally ripened potassium-rich bananas.', 60.00, 80, 'Fruits', 'banana.jpg'),
('Alphonso Mangoes (1 kg)', 'Sweet aromatic seasonal mangoes.', 220.00, 30, 'Fruits', 'mango.jpg'),
('Farm Tomatoes (1 kg)', 'Firm, ripe red tomatoes for everyday cooking.', 40.00, 90, 'Vegetables', 'tomato.jpg'),
('Potatoes (1 kg)', 'Clean, sorted farm potatoes.', 35.00, 120, 'Vegetables', 'potato.jpg'),
('Red Onions (1 kg)', 'Crisp red onions for salads and curries.', 45.00, 110, 'Vegetables', 'onion.jpg'),
('Fresh Milk (1 Litre)', 'Pasteurized full-cream dairy milk.', 64.00, 70, 'Dairy', 'milk.jpg'),
('Fresh Malai Paneer (200g)', 'Soft, fresh cottage cheese block.', 95.00, 40, 'Dairy', 'paneer.jpg'),
('Salted Table Butter (100g)', 'Smooth dairy butter for toast and baking.', 58.00, 55, 'Dairy', 'butter.jpg'),
('Crispy Potato Chips', 'Lightly salted crunchy potato wafers.', 25.00, 95, 'Snacks', 'chips.jpg'),
('Fresh Sandwich Bread', 'Soft baked sliced loaf for breakfast toasts.', 45.00, 45, 'Bakery', 'bread.jpg');

CREATE TABLE IF NOT EXISTS cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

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
