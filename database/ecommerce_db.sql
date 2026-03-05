-- Database for Smart E-Commerce Business Management System
-- Updated with Security Improvements

CREATE DATABASE IF NOT EXISTS ecommerce_db;
USE ecommerce_db;

-- 1. Users Table (Admin and Customers)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_role (role)
);

-- 2. Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    category VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_stock (stock),
    INDEX idx_category (category),
    INDEX idx_active (is_active)
);

-- 3. Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(15),
    customer_address TEXT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('cod', 'online') DEFAULT 'cod',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_order_date (order_date),
    INDEX idx_email (customer_email)
);

-- 4. Order Items Table (Normalization)
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) GENERATED ALWAYS AS (quantity * price) STORED,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id)
);

-- 5. Inventory History Table (Audit Trail)
CREATE TABLE IF NOT EXISTS inventory_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    change_type ENUM('stock_in', 'stock_out', 'adjustment') NOT NULL,
    quantity_before INT NOT NULL,
    quantity_change INT NOT NULL,
    quantity_after INT NOT NULL,
    reference_type VARCHAR(50),
    reference_id INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product_id (product_id),
    INDEX idx_created_at (created_at)
);

-- 6. Categories Table (Optional - for future expansion)
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Data: Admin User with Hashed Password
-- Password: admin123 (hashed using PHP password_hash)
-- Note: This hash will need to be regenerated using the update_admin_password.php script
INSERT INTO users (username, password, role, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'admin@smartshop.com');

-- Sample Customer
INSERT INTO users (username, password, role, email) VALUES 
('customer1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'customer@example.com');

-- Sample Categories
INSERT INTO categories (name, description) VALUES 
('Electronics', 'Electronic gadgets and devices'),
('Accessories', 'Tech accessories and peripherals'),
('Gaming', 'Gaming equipment and accessories'),
('Audio', 'Audio devices and headphones');

-- Sample Products
INSERT INTO products (name, description, price, stock, image, category) VALUES 
('Smart Watch Pro', 'Feature-rich smart watch with health tracking, heart rate monitor, GPS.', 2500.00, 50, 'watch.jpg', 'Electronics'),
('Wireless Earbuds X1', 'Premium noise-cancelling wireless earbuds with 30hr battery life.', 1500.00, 30, 'earbuds.jpg', 'Audio'),
('RGB Gaming Mouse', 'High-precision RGB gaming mouse with 16000 DPI and programmable buttons.', 800.00, 100, 'mouse.jpg', 'Gaming'),
('Mechanical Keyboard Pro', 'Tactile mechanical keyboard with RGB backlight and blue switches.', 3500.00, 20, 'keyboard.jpg', 'Gaming'),
('USB-C Hub', '7-in-1 USB-C hub with HDMI, USB 3.0, SD card reader.', 1200.00, 45, 'usb_hub.jpg', 'Accessories'),
('Laptop Stand', 'Adjustable aluminum laptop stand for better ergonomics.', 600.00, 60, 'laptop_stand.jpg', 'Accessories');

-- Sample Order
INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount, status) VALUES 
('John Doe', 'john@example.com', '9876543210', '123 Main Street, Ahmedabad, Gujarat - 380001', 4000.00, 'delivered'),
('Jane Smith', 'jane@example.com', '9876543211', '456 Park Avenue, Ahmedabad, Gujarat - 380002', 2500.00, 'pending');

-- Sample Order Items
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES 
(1, 1, 1, 2500.00),
(1, 2, 1, 1500.00),
(2, 1, 1, 2500.00);

-- 7. Triggers for Business Logic

-- Trigger to reduce stock after an order is placed
DELIMITER //
CREATE TRIGGER after_order_item_insert 
AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    DECLARE current_stock INT;
    
    -- Get current stock
    SELECT stock INTO current_stock FROM products WHERE id = NEW.product_id;
    
    -- Update product stock
    UPDATE products 
    SET stock = stock - NEW.quantity
    WHERE id = NEW.product_id;
    
    -- Log inventory change
    INSERT INTO inventory_history (product_id, change_type, quantity_before, quantity_change, quantity_after, reference_type, reference_id)
    VALUES (NEW.product_id, 'stock_out', current_stock, -NEW.quantity, current_stock - NEW.quantity, 'order', NEW.order_id);
END;
//
DELIMITER ;

-- Trigger to restore stock if order is cancelled
DELIMITER //
CREATE TRIGGER after_order_status_update
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF OLD.status != 'cancelled' AND NEW.status = 'cancelled' THEN
        -- Restore stock for all items in the order
        UPDATE products p
        INNER JOIN order_items oi ON p.id = oi.product_id
        SET p.stock = p.stock + oi.quantity
        WHERE oi.order_id = NEW.id;
    END IF;
END;
//
DELIMITER ;

-- Trigger to log stock updates
DELIMITER //
CREATE TRIGGER after_product_stock_update
AFTER UPDATE ON products
FOR EACH ROW
BEGIN
    IF OLD.stock != NEW.stock THEN
        INSERT INTO inventory_history (product_id, change_type, quantity_before, quantity_change, quantity_after, notes)
        VALUES (NEW.id, 'adjustment', OLD.stock, NEW.stock - OLD.stock, NEW.stock, 'Manual stock adjustment');
    END IF;
END;
//
DELIMITER ;

-- Views for easier querying

-- Low Stock Products View
CREATE OR REPLACE VIEW low_stock_products AS
SELECT id, name, stock, price, category
FROM products
WHERE stock < 5 AND is_active = TRUE
ORDER BY stock ASC;

-- Recent Orders View
CREATE OR REPLACE VIEW recent_orders AS
SELECT o.id, o.customer_name, o.customer_email, o.total_amount, o.status, o.order_date,
       COUNT(oi.id) as item_count
FROM orders o
LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id
ORDER BY o.order_date DESC;

-- Product Sales Summary View
CREATE OR REPLACE VIEW product_sales_summary AS
SELECT p.id, p.name, p.price, p.stock,
       COALESCE(SUM(oi.quantity), 0) as total_sold,
       COALESCE(SUM(oi.quantity * oi.price), 0) as total_revenue
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
GROUP BY p.id;

-- Stored Procedures

-- Get Order Summary
DELIMITER //
CREATE PROCEDURE GetOrderSummary(IN orderId INT)
BEGIN
    SELECT o.*, 
           GROUP_CONCAT(CONCAT(p.name, ' (', oi.quantity, ')') SEPARATOR ', ') as items
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE o.id = orderId
    GROUP BY o.id;
END;
//
DELIMITER ;

-- Get Sales Report
DELIMITER //
CREATE PROCEDURE GetSalesReport(IN startDate DATE, IN endDate DATE)
BEGIN
    SELECT DATE(order_date) as date,
           COUNT(id) as total_orders,
           SUM(total_amount) as total_sales,
           AVG(total_amount) as average_order_value
    FROM orders
    WHERE order_date BETWEEN startDate AND endDate
    GROUP BY DATE(order_date)
    ORDER BY date DESC;
END;
//
DELIMITER ;