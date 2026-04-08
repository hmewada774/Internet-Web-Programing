-- schema.sql — Run this first in phpMyAdmin or MySQL CLI
-- Command: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS auth_system;
USE auth_system;

CREATE TABLE IF NOT EXISTS users (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(100)   NOT NULL,
    email          VARCHAR(150)   NOT NULL UNIQUE,
    password       VARCHAR(255)   NOT NULL,
    remember_token VARCHAR(64)    DEFAULT NULL,
    created_at     TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
);

-- Optional: insert a test user (password = "password123")
-- INSERT INTO users (name, email, password)
-- VALUES ('Test User', 'test@example.com', '$2y$10$abcdefghijk...');
