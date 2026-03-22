<?php
// Quick fix script
echo "<h1>Quick Fix for 24/7 Medisin</h1>";

// Create config.php if missing
if (!file_exists('config.php')) {
    $config = '<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "medicin_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]));
}

$conn->set_charset("utf8");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>';
    file_put_contents('config.php', $config);
    echo "<p>✓ config.php created</p>";
} else {
    echo "<p>✓ config.php exists</p>";
}

// Create css folder if missing
if (!is_dir('css')) {
    mkdir('css');
    echo "<p>✓ css folder created</p>";
}

// Create js folder if missing
if (!is_dir('js')) {
    mkdir('js');
    echo "<p>✓ js folder created</p>";
}

// Check if style.css exists in css folder
if (!file_exists('css/style.css')) {
    echo "<p style='color:red'>✗ style.css is missing from css folder!</p>";
}

// Check if JS files exist
$js_files = ['api.js', 'auth.js', 'main.js'];
foreach ($js_files as $js_file) {
    if (!file_exists("js/$js_file")) {
        echo "<p style='color:red'>✗ js/$js_file is missing!</p>";
    }
}

echo "<hr>";
echo "<p>Now visit: <a href='setup.php'>setup.php</a> to setup the database</p>";
echo "<p>Then visit: <a href='login.html'>login.html</a> to login</p>";
?>