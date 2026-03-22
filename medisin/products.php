<?php
require_once 'config.php';

if (!isset($_SESSION['role'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// GET Products
if ($method === 'GET') {
    $id = $_GET['id'] ?? null;
    
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        echo json_encode(['success' => true, 'product' => $product]);
        $stmt->close();
    } else {
        $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        echo json_encode(['success' => true, 'products' => $products]);
    }
}

// POST - Add Product (Admin Only)
elseif ($method === 'POST' && $_SESSION['role'] === 'admin') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $name = $data['name'];
    $category = $data['category'] ?? '';
    $price = $data['price'];
    $stock = $data['stock'];
    $description = $data['description'] ?? '';
    
    $stmt = $conn->prepare("INSERT INTO products (name, category, price, stock, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdis", $name, $category, $price, $stock, $description);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product added successfully', 'id' => $stmt->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add product']);
    }
    $stmt->close();
}

// PUT - Update Product (Admin Only)
elseif ($method === 'PUT' && $_SESSION['role'] === 'admin') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];
    $name = $data['name'];
    $category = $data['category'];
    $price = $data['price'];
    $stock = $data['stock'];
    $description = $data['description'];
    
    $stmt = $conn->prepare("UPDATE products SET name=?, category=?, price=?, stock=?, description=? WHERE id=?");
    $stmt->bind_param("ssdisi", $name, $category, $price, $stock, $description, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update product']);
    }
    $stmt->close();
}

// DELETE - Delete Product (Admin Only)
elseif ($method === 'DELETE' && $_SESSION['role'] === 'admin') {
    $id = $_GET['id'] ?? null;
    
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete product']);
        }
        $stmt->close();
    }
}
?>