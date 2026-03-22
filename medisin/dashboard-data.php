<?php
require_once 'config.php';

if (!isset($_SESSION['role'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    // Get Statistics with error handling
    $total_products = $conn->query("SELECT COUNT(*) as count FROM products");
    $total_products = $total_products ? $total_products->fetch_assoc()['count'] : 0;
    
    $low_stock = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock < 20");
    $low_stock = $low_stock ? $low_stock->fetch_assoc()['count'] : 0;
    
    $total_sales_today = $conn->query("SELECT COALESCE(SUM(total_price), 0) as total FROM orders WHERE DATE(sale_date) = CURDATE()");
    $total_sales_today = $total_sales_today ? $total_sales_today->fetch_assoc()['total'] : 0;
    
    $total_orders_today = $conn->query("SELECT COUNT(*) as count FROM orders WHERE DATE(sale_date) = CURDATE()");
    $total_orders_today = $total_orders_today ? $total_orders_today->fetch_assoc()['count'] : 0;
    
    $stats = [
        'total_products' => (int)$total_products,
        'low_stock' => (int)$low_stock,
        'total_sales_today' => (float)$total_sales_today,
        'total_orders_today' => (int)$total_orders_today
    ];
    
    echo json_encode(['success' => true, 'stats' => $stats]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error fetching stats: ' . $e->getMessage()]);
}
?>