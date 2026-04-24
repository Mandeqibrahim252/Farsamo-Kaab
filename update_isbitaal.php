<?php
require_once 'db.php';
$conn->query("UPDATE xirfadaha SET magaca = 'Isbitaal' WHERE magaca = 'Cusbitaal'");
$conn->query("UPDATE farsamo_yaqaannada SET xirfadda = 'Isbitaal' WHERE xirfadda = 'Cusbitaal'");
echo "✅ Cusbitaal → Isbitaal";
$conn->close();
?>