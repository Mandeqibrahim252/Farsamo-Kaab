<?php
require_once 'db.php';

$conn->query("CREATE TABLE IF NOT EXISTS settings (
    setting VARCHAR(50) PRIMARY KEY,
    value INT DEFAULT 0
)");

$conn->query("INSERT IGNORE INTO settings (setting, value) VALUES ('allow_registration', 1)");
$conn->query("INSERT IGNORE INTO settings (setting, value) VALUES ('admin_password', '')");

echo "Settings table ready!";

$conn->close();
?>