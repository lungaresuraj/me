-- Create Database
CREATE DATABASE IF NOT EXISTS medicin_db;
USE medicin_db;

-- Staff Table
CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    category VARCHAR(100),
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    sold_by VARCHAR(100),
    customer_name VARCHAR(100),
    customer_phone VARCHAR(20),
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Insert Default Admin
INSERT INTO admins (username, password, fullname) VALUES 
('admin', 'admin123', 'Administrator');

-- Insert Default Staff
INSERT INTO staff (username, password, fullname, email, phone) VALUES 
('staff1', 'staff123', 'John Carter', 'john@medisin.com', '9876543210'),
('jane_pharm', 'pharm123', 'Jane Doe', 'jane@medisin.com', '9876543211');

-- Insert Default Products (Pills and Other Items)
INSERT INTO products (name, category, price, stock, description) VALUES
('Paracetamol 500mg', 'Pill', 25.00, 100, 'Fever & Pain relief medicine'),
('Ibuprofen 400mg', 'Pill', 45.50, 80, 'Anti-inflammatory pain reliever'),
('Amoxicillin 250mg', 'Antibiotic', 120.00, 50, 'Bacterial infection treatment'),
('Vitamin C 1000mg', 'Supplement', 85.00, 200, 'Immunity booster tablets'),
('Cough Syrup', 'Syrup', 95.00, 40, 'Dry cough relief syrup'),
('Bandages Pack', 'First Aid', 35.00, 150, 'Sterile gauze bandages'),
('Blood Pressure Monitor', 'Device', 2200.00, 10, 'Digital BP monitoring machine'),
('Sanitizer 500ml', 'Hygiene', 120.00, 90, 'Alcohol-based hand sanitizer'),
('Aspirin 100mg', 'Pill', 15.00, 200, 'Blood thinner and pain relief'),
('Cetirizine 10mg', 'Antihistamine', 8.00, 150, 'Allergy relief tablets'),
('Insulin Pen', 'Diabetes', 450.00, 25, 'Diabetes management'),
('Face Mask Pack', 'Protection', 50.00, 300, '3-ply surgical masks'),
('Dettol Antiseptic', 'Hygiene', 85.00, 60, 'Antiseptic liquid'),
('Thermometer Digital', 'Device', 120.00, 35, 'Digital body thermometer'),
('Calcium Tablets', 'Supplement', 180.00, 75, 'Calcium & Vitamin D3');