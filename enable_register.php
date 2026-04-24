<?php
require_once 'db.php';
$conn->query("UPDATE settings SET value = 1 WHERE setting = 'allow_registration'");
echo "✅ Diwan galid waa loo-fashiley!";
$conn->close();
?>