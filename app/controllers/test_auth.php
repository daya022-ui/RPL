<?php
/**
 * File test untuk cek error
 * Simpan di: app/controllers/test_auth.php
 * Akses: localhost/skillsync/app/controllers/test_auth.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Auth System</h2>";

// Test 1: Session
session_start();
echo "✓ Session started<br>";

// Test 2: File exists
$files = [
    'User.php' => '../models/User.php',
    'database.php' => '../config/database.php',
];

foreach ($files as $name => $path) {
    if (file_exists($path)) {
        echo "✓ File $name exists<br>";
    } else {
        echo "✗ File $name NOT FOUND at: " . realpath('.') . "/$path<br>";
    }
}

// Test 3: Database connection
try {
    require_once '../config/database.php';
    $db = new Database();
    $conn = $db->getConnection();
    
    if ($conn) {
        echo "✓ Database connected<br>";
        
        // Test query
        $result = $conn->query("SELECT COUNT(*) as count FROM users");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "✓ Users table accessible (rows: " . $row['count'] . ")<br>";
        }
    } else {
        echo "✗ Database connection failed<br>";
    }
} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "<br>";
}

// Test 4: POST simulation
echo "<hr>";
echo "<h3>Test Login Form</h3>";
echo '<form method="POST" action="AuthController.php?action=login">';
echo 'Email: <input type="email" name="email" value="test@example.com"><br><br>';
echo 'Password: <input type="password" name="password" value="password123"><br><br>';
echo '<button type="submit">Test Login</button>';
echo '</form>';
?>