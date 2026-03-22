<?php
require_once 'config.php';

if (!isset($_SESSION['role'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Get staff members (both admin and staff)
$staff = [];

// Get admins
$adminQuery = $conn->query("SELECT fullname, username, email, phone, 'Admin' as role, 'Administrator' as position FROM admins");
if ($adminQuery && $adminQuery->num_rows > 0) {
    while ($row = $adminQuery->fetch_assoc()) {
        $staff[] = $row;
    }
}

// Get staff
$staffQuery = $conn->query("SELECT fullname, username, email, phone, 'Staff' as role, 'Pharmacist' as position FROM staff");
if ($staffQuery && $staffQuery->num_rows > 0) {
    while ($row = $staffQuery->fetch_assoc()) {
        $staff[] = $row;
    }
}

// If no staff found, return default data
if (empty($staff)) {
    $staff = [
        [
            'fullname' => 'Dr. Admin User',
            'username' => 'admin',
            'email' => 'admin@247medisin.com',
            'phone' => '+91 98765 43210',
            'role' => 'Admin',
            'position' => 'Chief Pharmacist'
        ],
        [
            'fullname' => 'John Carter',
            'username' => 'staff1',
            'email' => 'john@247medisin.com',
            'phone' => '+91 98765 43211',
            'role' => 'Staff',
            'position' => 'Senior Pharmacist'
        ],
        [
            'fullname' => 'Jane Doe',
            'username' => 'jane_pharm',
            'email' => 'jane@247medisin.com',
            'phone' => '+91 98765 43212',
            'role' => 'Staff',
            'position' => 'Pharmacy Technician'
        ]
    ];
}

echo json_encode(['success' => true, 'staff' => $staff]);
?>