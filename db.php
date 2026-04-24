<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "farsamo_kaab";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Xog ku xirid ma heysato: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>