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

$sql = "CREATE TABLE IF NOT EXISTS xirfadaha (
    id INT AUTO_INCREMENT PRIMARY KEY,
    magaca VARCHAR(100) NOT NULL UNIQUE,
    icon VARCHAR(10) DEFAULT '🔧',
    faafinta TEXT,
    taariikh TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$conn->query($sql);

$check = $conn->query("SELECT COUNT(*) as total FROM xirfadaha")->fetch_assoc()['total'];

if ($check == 0) {
    $insert = "INSERT INTO xirfadaha (magaca, icon, faafinta) VALUES 
    ('Koronto-yaqaan', '⚡', 'Farsamo-yaqaannada korontada waxaa ku hawl gala shaqooyinka korontooda, dayrka korontada, iyo habeennimo.'),
    ('Tuubiste', '🔧', 'Farsamo-yaqaannada tuubiska waxaa ku hawl gala isku xirka biyaha, soo saarida biyaha, iyo dayrka tuubiyada.'),
    ('Nadiafadda', '🛠️', 'Farsamo-yaqaannada nadiafadda waxaa ku hawl gala nadiifinta, burburinta wasakhada, iyo xakamaynta caafimaadka.')";
    $conn->query($insert);
}

$conn->close();

header("Location: view_all.php");
exit;
?>