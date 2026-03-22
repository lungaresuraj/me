<?php
require_once 'config.php';

if (!isset($_SESSION['role'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// GET Orders
if ($method === 'GET') {
    $result = $conn->query("
        SELECT o.*, p.name as product_name 
        FROM orders o 
        LEFT JOIN products p ON o.product_id = p.id 
        ORDER BY o.sale_date DESC 
        LIMIT 50
    ");
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    echo json_encode(['success' => true, 'orders' => $orders]);
}

// POST - Create Sale
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $product_id = $data['product_id'];
    $quantity = $data['quantity'];
    $customer_name = $data['customer_name'] ?? '';
    $customer_phone = $data['customer_phone'] ?? '';
    
    // Get product details
    $product = $conn->query("SELECT price, stock, name FROM products WHERE id = $product_id")->fetch_assoc();
    
    if ($product && $product['stock'] >= $quantity && $quantity > 0) {
        $total = $product['price'] * $quantity;
        $new_stock = $product['stock'] - $quantity;
        
        // Update stock
        $conn->query("UPDATE products SET stock = $new_stock WHERE id = $product_id");
        
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (product_id, quantity, total_price, sold_by, customer_name, customer_phone) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iidsss", $product_id, $quantity, $total, $_SESSION['name'], $customer_name, $customer_phone);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Sale recorded successfully',
                'total' => $total,
                'product' => $product['name'],
                'quantity' => $quantity
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to record sale']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Insufficient stock or invalid quantity']);
    }
}
?>