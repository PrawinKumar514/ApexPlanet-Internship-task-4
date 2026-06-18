-- File: database/food_ordering.sql

CREATE DATABASE IF NOT EXISTS food_ordering;
USE food_ordering;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') DEFAULT 'customer',
    profile_image VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Foods table
CREATE TABLE foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_name VARCHAR(100) NOT NULL,
    description TEXT,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default_food.png',
    status ENUM('available','unavailable') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10,2) NOT NULL,
    order_status ENUM('pending','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_food_id (food_id),
    INDEX idx_order_status (order_status)
) ENGINE=InnoDB;

-- Insert sample admin account (password: admin123)
INSERT INTO users (full_name, email, password, role) 
VALUES ('Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample categories/foods
INSERT INTO foods (food_name, description, category, price, status) VALUES
('Margherita Pizza', 'Classic cheese and tomato', 'Pizza', 8.99, 'available'),
('Pepperoni Pizza', 'Pepperoni and cheese', 'Pizza', 10.99, 'available'),
('Cheeseburger', 'Beef patty with cheese', 'Burger', 6.99, 'available'),
('Veggie Burger', 'Plant-based patty', 'Burger', 7.49, 'available'),
('Coca Cola', 'Regular soda', 'Drinks', 1.99, 'available'),
('Lemonade', 'Fresh lemonade', 'Drinks', 2.49, 'available'),
('Chocolate Cake', 'Rich chocolate slice', 'Desserts', 4.99, 'available'),
('Ice Cream Sundae', 'Vanilla with toppings', 'Desserts', 3.99, 'available'),
('Masala Dosa', 'Crispy dosa with potato', 'South Indian', 5.99, 'available'),
('Idli Sambar', 'Steamed rice cakes', 'South Indian', 4.49, 'available'),
('Butter Naan', 'Soft bread with butter', 'North Indian', 2.99, 'available'),
('Paneer Butter Masala', 'Cottage cheese curry', 'North Indian', 9.99, 'available');