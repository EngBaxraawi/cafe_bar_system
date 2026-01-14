-- Café/Bar Management System Database Schema
-- Version 1.0.0

-- Create database
CREATE DATABASE IF NOT EXISTS cafe_bar_system;
USE cafe_bar_system;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    sex ENUM('Male', 'Female', 'Other') NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100) UNIQUE NOT NULL,
    profile_picture VARCHAR(255),
    user_type ENUM('admin', 'staff', 'customer') DEFAULT 'customer',
    user_status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    category_description TEXT,
    category_status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    product_description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    product_image VARCHAR(255),
    product_status ENUM('available', 'unavailable') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    order_status ENUM('pending', 'preparing', 'served', 'completed', 'cancelled') DEFAULT 'pending',
    total_amount DECIMAL(10, 2) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity Log table
CREATE TABLE IF NOT EXISTS activity_log (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
INSERT INTO users (first_name, last_name, sex, username, password, email, user_type, user_status) 
VALUES ('Admin', 'User', 'Male', 'admin', '$2y$10$YourHashedPasswordHere', 'admin@cafebar.com', 'admin', 'active');

-- Insert sample categories
INSERT INTO categories (category_name, category_description, category_status) VALUES
('Coffee', 'Various types of coffee beverages', 'active'),
('Tea', 'Selection of hot and cold teas', 'active'),
('Soft Drinks', 'Non-alcoholic beverages', 'active'),
('Alcoholic Drinks', 'Beer, wine, and spirits', 'active'),
('Pastries', 'Fresh baked goods and desserts', 'active'),
('Sandwiches', 'Various sandwich options', 'active');

-- Insert sample products
INSERT INTO products (category_id, product_name, product_description, price, product_status) VALUES
(1, 'Espresso', 'Single shot of espresso', 2.50, 'available'),
(1, 'Cappuccino', 'Espresso with steamed milk and foam', 3.50, 'available'),
(1, 'Latte', 'Espresso with steamed milk', 3.75, 'available'),
(2, 'Green Tea', 'Fresh brewed green tea', 2.50, 'available'),
(2, 'Black Tea', 'Traditional black tea', 2.50, 'available'),
(3, 'Coca Cola', '330ml bottle', 2.00, 'available'),
(3, 'Orange Juice', 'Fresh orange juice', 3.00, 'available'),
(4, 'Beer', 'Local craft beer', 5.00, 'available'),
(5, 'Croissant', 'Butter croissant', 2.50, 'available'),
(5, 'Chocolate Cake', 'Rich chocolate cake slice', 4.00, 'available'),
(6, 'Club Sandwich', 'Triple decker sandwich', 8.50, 'available'),
(6, 'Caesar Wrap', 'Chicken Caesar wrap', 7.50, 'available');

-- Create indexes for better performance
CREATE INDEX idx_user_username ON users(username);
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_product_category ON products(category_id);
CREATE INDEX idx_order_user ON orders(user_id);
CREATE INDEX idx_order_status ON orders(order_status);
CREATE INDEX idx_order_item_order ON order_items(order_id);
CREATE INDEX idx_activity_user ON activity_log(user_id);
