-- schema.sql — Run this first in phpMyAdmin or MySQL CLI
-- Command: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS product_search;
USE product_search;

CREATE TABLE IF NOT EXISTS products (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(150)   NOT NULL,
    category   VARCHAR(80)    NOT NULL,
    price      DECIMAL(10,2)  NOT NULL,
    created_at TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name     (name),
    INDEX idx_category (category)
);

-- Sample product data
INSERT INTO products (name, category, price) VALUES
('Samsung Galaxy S25',          'Electronics',  74999.00),
('Apple iPhone 16',             'Electronics',  89999.00),
('OnePlus 13',                  'Electronics',  59999.00),
('Sony WH-1000XM6 Headphones',  'Electronics',  29999.00),
('Boat Airdopes 131',           'Electronics',   1999.00),
('JBL Charge 5 Speaker',        'Electronics',   9999.00),
('Levi Jeans 511 Slim Fit',     'Clothing',      3499.00),
('Nike Air Max 270',            'Clothing',      8999.00),
('Puma Graphic T-Shirt',        'Clothing',       999.00),
('Allen Solly Formal Shirt',    'Clothing',      1499.00),
('Clean Code by Robert Martin', 'Books',          799.00),
('The Pragmatic Programmer',    'Books',          899.00),
('PHP & MySQL Novice to Ninja', 'Books',          649.00),
('Head First Design Patterns',  'Books',          899.00),
('Leather Wallet Slim',         'Accessories',   1299.00),
('Fossil Sport Watch',          'Accessories',  12499.00),
('Ray-Ban Aviator Classic',     'Accessories',   9499.00),
('Wildcraft 45L Backpack',      'Accessories',   2999.00);

-- Verify data
SELECT * FROM products ORDER BY category, name;
