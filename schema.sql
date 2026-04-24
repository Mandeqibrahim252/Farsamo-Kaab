-- Farsamo-Kaab Database Schema
-- Database: farsamo_kaab

CREATE DATABASE IF NOT EXISTS farsamo_kaab;
USE farsamo_kaab;

-- Table: farsamo_yaqaannada (Skilled Workers)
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

-- Table: codsiyada (Requests)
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

-- Table: messages (SMS Logs)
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

-- Sample Data: Test Farsamo-yaqaannada
INSERT INTO farsamo_yaqaannada (magaca, xirfadda, taleefanka, email, degmo, shaqo_feejignimo, xog_daabacan) VALUES
('Ahmed Mohamed Cali', 'Koronto-yaqaan', '0612345678', 'ahmed@email.com', 'Mogadishu', 5, 'Koronto-yaqaan waayo 5 sano oo talan'),
('Mohamud Ali Yusuf', 'Tuubiste', '0623456789', 'mohamud@email.com', 'Hargeisa', 8, 'Tuubiste waayo 8 sano oo talan'),
('Fatuma Ahmed Ibrahim', 'Nadiafadda', '0634567890', 'fatuma@email.com', 'Bosaso', 3, 'Nadiifad waayo 3 sano'),
('Abdiwahab Ali', 'Koronto-yaqaan', '0645678901', 'abdiwahab@email.com', 'Kismayo', 6, 'Koronto-yaqaan waayo 6 sano'),
('Samatar Omar', 'Tuubiste', '0656789012', 'samatar@email.com', 'Jowhar', 4, 'Tuubiste waayo 4 sano'),
('Ayanle Hussein', 'Nadiafadda', '0667890123', 'ayanle@email.com', 'Burco', 7, 'Nadiifad waayo 7 sano');