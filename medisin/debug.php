<?php
echo "<h1>24/7 Medisin - Debug Information</h1>";

// Check PHP version
echo "<h2>PHP Information:</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";

// Check file paths
echo "<h2>File Structure:</h2>";
$files = scandir(__DIR__);
echo "<ul>";
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        if (is_dir($file)) {
            echo "<li><strong>📁 $file/</strong></li>";
            $subfiles = scandir($file);
            foreach ($subfiles as $subfile) {
                if ($subfile != '.' && $subfile != '..') {
                    echo "<li style='margin-left: 20px;'>  📄 $subfile</li>";
                }
            }
        } else {
            echo "<li>📄 $file</li>";
        }
    }
}
echo "</ul>";

// Check database connection
echo "<h2>Database Connection:</h2>";
require_once 'config.php';

if ($conn->ping()) {
    echo "<p style='color:green'>✓ Database connection successful</p>";
    
    // Check tables
    $tables = $conn->query("SHOW TABLES");
    if ($tables && $tables->num_rows > 0) {
        echo "<p style='color:green'>✓ Tables found:</p><ul>";
        while ($row = $tables->fetch_array()) {
            $count = $conn->query("SELECT COUNT(*) as cnt FROM " . $row[0])->fetch_assoc();
            echo "<li>" . $row[0] . " (" . $count['cnt'] . " records)</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:red'>✗ No tables found. Please run setup.php</p>";
    }
} else {
    echo "<p style='color:red'>✗ Database connection failed</p>";
}

// Check if required files exist
echo "<h2>Required Files:</h2>";
$required_files = ['login.html', 'admin-dashboard.html', 'staff-dashboard.html', 'about.html', 'auth.php', 'products.php', 'orders.php', 'dashboard-data.php'];
echo "<ul>";
foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "<li style='color:green'>✓ $file</li>";
    } else {
        echo "<li style='color:red'>✗ $file (MISSING)</li>";
    }
}
echo "</ul>";

// Check CSS and JS folders
echo "<h2>Assets:</h2>";
if (is_dir('css') && file_exists('css/style.css')) {
    echo "<p style='color:green'>✓ CSS folder and style.css exist</p>";
} else {
    echo "<p style='color:red'>✗ CSS folder or style.css missing</p>";
}

if (is_dir('js') && file_exists('js/api.js') && file_exists('js/auth.js') && file_exists('js/main.js')) {
    echo "<p style='color:green'>✓ JS files exist</p>";
} else {
    echo "<p style='color:red'>✗ JS files missing</p>";
}

echo "<hr>";
echo "<h2>Next Steps:</h2>";
echo "<ol>";
echo "<li>Run <a href='setup.php'>setup.php</a> to ensure database is configured</li>";
echo "<li>Go to <a href='login.html'>login.html</a> to access the system</li>";
echo "<li>If login doesn't work, check the browser console for errors (F12)</li>";
echo "</ol>";
?>