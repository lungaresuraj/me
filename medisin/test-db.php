<?php
require_once 'config.php';

echo "<h2>Database Connection Test</h2>";

// Check if database exists
$result = $conn->query("SHOW TABLES");
if ($result) {
    echo "<p style='color:green'>✓ Database connected successfully!</p>";
    echo "<h3>Tables in database:</h3>";
    echo "<ul>";
    while ($row = $result->fetch_array()) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>✗ Error: " . $conn->error . "</p>";
}

// Check if products exist
$products = $conn->query("SELECT COUNT(*) as count FROM products");
if ($products) {
    $count = $products->fetch_assoc();
    echo "<p>Total products: " . $count['count'] . "</p>";
}

// Check if staff exists
$staff = $conn->query("SELECT COUNT(*) as count FROM staff");
if ($staff) {
    $count = $staff->fetch_assoc();
    echo "<p>Total staff: " . $count['count'] . "</p>";
}

echo "<br><a href='login.html'>Go to Login Page</a>";
?>