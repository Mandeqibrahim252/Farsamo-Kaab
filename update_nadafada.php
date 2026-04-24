<?php
require_once 'db.php';
$conn->query("UPDATE xirfadaha SET magaca = 'Nadafada' WHERE magaca = 'Nadiafadda'");
$conn->query("UPDATE farsamo_yaqaannada SET xirfadda = 'Nadafada' WHERE xirfadda = 'Nadiafadda'");
echo "✅ Updated Nadiafadda → Nadafada";
$conn->close();
?>