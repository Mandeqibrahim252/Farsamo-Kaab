<?php
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("❌ Connection Failed: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS farsamo_kaab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "✅ Database 'farsamo_kaab' created!<br>";
} else {
    echo "❌ Error: " . $conn->error . "<br>";
}

$conn->select_db("farsamo_kaab");

$sql_tables = "
CREATE TABLE IF NOT EXISTS farsamo_yaqaannada (
    id INT AUTO_INCREMENT PRIMARY KEY,
    magaca VARCHAR(100) NOT NULL,
    xirfadda VARCHAR(50) NOT NULL,
    taleefanka VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    degmo VARCHAR(100),
    shaqo_feejignimo INT DEFAULT 0,
    xog_daabacan VARCHAR(500),
    taariikh_daabac TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_xirfadda (xirfadda),
    INDEX idx_magaca (magaca)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS codsiyada (
    id INT AUTO_INCREMENT PRIMARY KEY,
    magaca_macmiil VARCHAR(100) NOT NULL,
    taleefanka_macmiil VARCHAR(20) NOT NULL,
    qaybta VARCHAR(50) NOT NULL,
    faafinta TEXT,
    status ENUM('cusub', 'laga waray', 'la qabtay', 'dhammaystay') DEFAULT 'cusub',
    taariikh_codsi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_qaybta (qaybta),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codsi_id INT,
    farsamo_id INT,
    message_text TEXT NOT NULL,
    status ENUM('lo diray', 'la aqbalay', 'lagu fashilmay') DEFAULT 'lo diray',
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (codsi_id) REFERENCES codsiyada(id),
    FOREIGN KEY (farsamo_id) REFERENCES farsamo_yaqaannada(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if ($conn->multi_query($sql_tables)) {
    echo "✅ Tables created!<br>";
} else {
    echo "❌ Error creating tables: " . $conn->error . "<br>";
}

$conn->select_db("farsamo_kaab");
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
    echo "❌ Error inserting data: " . $conn->error;
}

$conn->close();
?>