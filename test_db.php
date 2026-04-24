<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>Test Database Connection</h3>";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "farsamo_kaab";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo "<p style='color:red'>❌ Connection Failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green'>✅ Database connected successfully!</p>";
    
    $conn->set_charset("utf8mb4");
    
    $result = $conn->query("SELECT COUNT(*) as total FROM farsamo_yaqaannada");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p>Tirada farsamo-yaqaannada ee database-ka: " . $row['total'] . "</p>";
    } else {
        echo "<p style='color:red'>❌ Table 'farsamo_yaqaannada' not found or empty</p>";
    }
}

$conn->close();
?>