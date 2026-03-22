<?php
// Database Setup Script
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$pass = '';

echo "<h1>24/7 Medisin - Database Setup</h1>";

// Create connection without database
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<p style='color:green'>✓ Connected to MySQL server</p>";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS medicin_db";
if ($conn->query($sql) === TRUE) {
    echo "<p style='color:green'>✓ Database 'medicin_db' created or already exists</p>";
} else {
    echo "<p style='color:red'>✗ Error creating database: " . $conn->error . "</p>";
}

// Select database
$conn->select_db('medicin_db');

// Create tables
$tables = [
    "staff" => "CREATE TABLE IF NOT EXISTS staff (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        fullname VARCHAR(100) NOT NULL,
        email VARCHAR(100),
        phone VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "admins" => "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        fullname VARCHAR(100) NOT NULL,
        email VARCHAR(100),
        phone VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "products" => "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        category VARCHAR(100),
        price DECIMAL(10,2) NOT NULL,
        stock INT DEFAULT 0,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "orders" => "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT,
        quantity INT NOT NULL,
        total_price DECIMAL(10,2) NOT NULL,
        sold_by VARCHAR(100),
        customer_name VARCHAR(100),
        customer_phone VARCHAR(20),
        sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
    )"
];

foreach ($tables as $table_name => $sql_query) {
    if ($conn->query($sql_query) === TRUE) {
        echo "<p style='color:green'>✓ Table '$table_name' created or already exists</p>";
    } else {
        echo "<p style='color:red'>✗ Error creating table '$table_name': " . $conn->error . "</p>";
    }
}

// Insert default admin if not exists
$check_admin = $conn->query("SELECT COUNT(*) as count FROM admins WHERE username = 'admin'");
$admin_exists = $check_admin->fetch_assoc();

if ($admin_exists['count'] == 0) {
    $conn->query("INSERT INTO admins (username, password, fullname, email, phone) VALUES 
        ('admin', 'admin123', 'Administrator', 'admin@247medisin.com', '9876543210')");
    echo "<p style='color:green'>✓ Default admin created (username: admin, password: admin123)</p>";
} else {
    echo "<p style='color:blue'>ℹ Default admin already exists</p>";
}

// Insert default staff if not exists
$check_staff = $conn->query("SELECT COUNT(*) as count FROM staff");
$staff_count = $check_staff->fetch_assoc();

if ($staff_count['count'] == 0) {
    $conn->query("INSERT INTO staff (username, password, fullname, email, phone) VALUES 
        ('staff1', 'staff123', 'John Carter', 'john@247medisin.com', '9876543211'),
        ('jane_pharm', 'pharm123', 'Jane Doe', 'jane@247medisin.com', '9876543212')");
    echo "<p style='color:green'>✓ Default staff created (staff1/staff123, jane_pharm/pharm123)</p>";
} else {
    echo "<p style='color:blue'>ℹ Staff already exists</p>";
}

// Insert default products if not exists
$check_products = $conn->query("SELECT COUNT(*) as count FROM products");
$products_count = $check_products->fetch_assoc();

if ($products_count['count'] == 0) {
    $default_products = [
        ['Paracetamol 500mg', 'Pill', 25.00, 100, 'Fever & Pain relief medicine'],
        ['Ibuprofen 400mg', 'Pill', 45.50, 80, 'Anti-inflammatory pain reliever'],
        ['Amoxicillin 250mg', 'Antibiotic', 120.00, 50, 'Bacterial infection treatment'],
        ['Vitamin C 1000mg', 'Supplement', 85.00, 200, 'Immunity booster tablets'],
        ['Cough Syrup', 'Syrup', 95.00, 40, 'Dry cough relief syrup'],
        ['Bandages Pack', 'First Aid', 35.00, 150, 'Sterile gauze bandages'],
        ['Blood Pressure Monitor', 'Device', 2200.00, 10, 'Digital BP monitoring machine'],
        ['Sanitizer 500ml', 'Hygiene', 120.00, 90, 'Alcohol-based hand sanitizer']
    ];
    
    $stmt = $conn->prepare("INSERT INTO products (name, category, price, stock, description) VALUES (?, ?, ?, ?, ?)");
    foreach ($default_products as $product) {
        $stmt->bind_param("ssdis", $product[0], $product[1], $product[2], $product[3], $product[4]);
        $stmt->execute();
    }
    $stmt->close();
    echo "<p style='color:green'>✓ Default products added (" . count($default_products) . " items)</p>";
} else {
    echo "<p style='color:blue'>ℹ Products already exist</p>";
}

$conn->close();

echo "<hr>";
echo "<h2>Setup Complete!</h2>";
echo "<p>You can now login to the system:</p>";
echo "<ul>";
echo "<li><strong>Admin Login:</strong> username: <code>admin</code> | password: <code>admin123</code></li>";
echo "<li><strong>Staff Login:</strong> username: <code>staff1</code> | password: <code>staff123</code></li>";
echo "</ul>";
echo "<br>";
echo "<a href='test-db.php' style='background: #0f172a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>Test Database Connection</a>";
echo "<a href='login.html' style='background: #2dd4bf; color: #0f172a; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";
?>