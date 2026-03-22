<?php
require_once 'config.php';

$action = $_GET['action'] ?? '';

if ($action === 'login') {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';
    $role = $data['role'] ?? '';
    
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username and password required']);
        exit;
    }
    
    if ($role === 'admin') {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            $_SESSION['user'] = $admin['username'];
            $_SESSION['role'] = 'admin';
            $_SESSION['name'] = $admin['fullname'];
            $_SESSION['login_time'] = time();
            echo json_encode(['success' => true, 'role' => 'admin', 'name' => $admin['fullname']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid admin credentials']);
        }
        $stmt->close();
        
    } elseif ($role === 'staff') {
        $stmt = $conn->prepare("SELECT * FROM staff WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $staff = $result->fetch_assoc();
            $_SESSION['user'] = $staff['username'];
            $_SESSION['role'] = 'staff';
            $_SESSION['name'] = $staff['fullname'];
            $_SESSION['login_time'] = time();
            echo json_encode(['success' => true, 'role' => 'staff', 'name' => $staff['fullname']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid staff credentials']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid role specified']);
    }
    
} elseif ($action === 'logout') {
    session_destroy();
    echo json_encode(['success' => true]);
    
} elseif ($action === 'check') {
    if (isset($_SESSION['role']) && isset($_SESSION['login_time'])) {
        // Session timeout after 8 hours
        if (time() - $_SESSION['login_time'] > 28800) {
            session_destroy();
            echo json_encode(['logged_in' => false, 'message' => 'Session expired']);
        } else {
            echo json_encode([
                'logged_in' => true,
                'role' => $_SESSION['role'],
                'name' => $_SESSION['name']
            ]);
        }
    } else {
        echo json_encode(['logged_in' => false]);
    }
}
?>