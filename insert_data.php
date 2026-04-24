<?php
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "farsamo_kaab";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$insert_sql = "INSERT INTO farsamo_yaqaannada (magaca, xirfadda, taleefanka, email, degmo, shaqo_feejignimo, xog_daabacan) VALUES 
('Abdullahi Mohamed Osman', 'Koronto-yaqaan', '0612345678', 'abdullahi@email.com', 'Mogadishu', 8, 'Koronto-yaqaan waayo 8 sano'),
('Ali Yusuf Caate', 'Tuubiste', '0623456789', 'ali@email.com', 'Mogadishu', 6, 'Tuubiste waayo 6 sano'),
('Ahmed Ibrahim Duale', 'Koronto-yaqaan', '0634567890', 'ahmed@email.com', 'Hargeisa', 10, 'Koronto-yaqaan waayo 10 sano'),
('Fatuma Hassan Mohamud', 'Nadiafadda', '0645678901', 'fatuma@email.com', 'Bosaso', 4, 'Nadiifad waayo 4 sano'),
('Mohamud Abdi Hassan', 'Tuubiste', '0656789012', 'mohamud@email.com', 'Kismayo', 7, 'Tuubiste waayo 7 sano'),
('Saida Ali Mohamed', 'Nadiafadda', '0667890123', 'saida@email.com', 'Jowhar', 5, 'Nadiifad waayo 5 sano'),
('Abdiqadir Yusuf Salad', 'Koronto-yaqaan', '0678901234', 'abdiqadir@email.com', 'Burco', 5, 'Koronto-yaqaan waayo 5 sano'),
('Ibrahim Mohammed Ali', 'Tuubiste', '0689012345', 'ibrahim@email.com', 'Galkacyo', 9, 'Tuubiste waayo 9 sano'),
('Amina Hussein Ali', 'Nadiafadda', '0690123456', 'amina@email.com', 'Berbera', 3, 'Nadiifad waayo 3 sano'),
('Yusuf Omar Abdi', 'Koronto-yaqaan', '0601234567', 'yusuf@email.com', 'Bossaso', 12, 'Koronto-yaqaan waayo 12 sano')";

if ($conn->query($insert_sql) === TRUE) {
    echo "✅ 10 farsamo-yaqaannada inserted!";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>