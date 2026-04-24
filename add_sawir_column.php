<?php
require_once 'db.php';
$conn->query("ALTER TABLE farsamo_yaqaannada ADD COLUMN sawir VARCHAR(255)");
echo "✅ Column 'sawir' added to database!";
$conn->close();
?>