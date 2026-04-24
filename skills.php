<?php
require_once 'db.php';

$categories = $conn->query("SELECT * FROM xirfadaha ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills - Farsamo-Kaab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .container { max-width: 1000px; margin: 0 auto; padding: 3rem 2rem; }
        h1 { color: #ffd700; font-size: 2.5rem; margin-bottom: 0.5rem; }
        .subtitle { color: #aaa; margin-bottom: 2rem; }
        
        .skills-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
        .skill-card { background: rgba(255,255,255,0.05); border-radius: 20px; padding: 2rem; border: 1px solid rgba(255,255,255,0.1); transition: all 0.3s; }
        .skill-card:hover { transform: translateY(-10px); border-color: #e94560; box-shadow: 0 20px 40px rgba(233,69,96,0.2); }
        .skill-icon { font-size: 3rem; margin-bottom: 1rem; }
        .skill-card h2 { color: #ffd700; font-size: 1.5rem; margin-bottom: 0.5rem; }
        .skill-card .count { display: inline-block; background: #e94560; padding: 0.3rem 1rem; border-radius: 15px; font-size: 0.9rem; margin-bottom: 1rem; }
        .skill-card p { color: #ccc; line-height: 1.6; margin-bottom: 1rem; }
        .skill-card .btn { display: inline-block; padding: 0.8rem 1.5rem; background: linear-gradient(90deg,#e94560,#ff6b6b); color: #fff; text-decoration: none; border-radius: 10px; transition: transform 0.3s; }
        .skill-card .btn:hover { transform: scale(1.05); }
        
        .add-skill { text-align: center; margin-top: 3rem; }
        .add-skill a { display: inline-block; padding: 1rem 2rem; background: rgba(255,255,255,0.1); color: #fff; text-decoration: none; border: 2px dashed rgba(255,255,255,0.3); border-radius: 15px; }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-tools"></i> Farsamo<span>-Kaab</span></div>
<nav>
            <ul>
                <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="about.php"><i class="fas fa-info-circle"></i> About Us</a></li>
                <li><a href="help.php"><i class="fas fa-question-circle"></i> Help Us</a></li>
                <li><a href="faq.php"><i class="fas fa-comments"></i> FAQ</a></li>
                <li><a href="skills.php"><i class="fas fa-tools"></i> Skills</a></li>
            </ul>
        </nav>
        <a href="register.php" class="btn-register"><i class="fas fa-user-plus"></i> So Biir</a>
    </header>
    <div class="container">
        <h1><i class="fas fa-tools"></i> Skills & Xirfadaha</h1>
        <p class="subtitle">Xirfadaha ay farsamo-yaqaannadu leeyihiin</p>
        
        <div class="skills-grid">
            <?php
            while ($cat = $categories->fetch_assoc()) {
                $count = $conn->query("SELECT COUNT(*) as total FROM farsamo_yaqaannada WHERE xirfadda = '" . $conn->real_escape_string($cat['magaca']) . "'")->fetch_assoc()['total'];
                echo '
                <div class="skill-card">
                    <div class="skill-icon">' . htmlspecialchars($cat['icon']) . '</div>
                    <h2>' . htmlspecialchars($cat['magaca']) . '</h2>
                    <span class="count">' . $count . ' farsamo-yaqaan</span>
                    <p>' . htmlspecialchars($cat['faafinta']) . '</p>
                    <a href="view_all.php?xirfadda=' . urlencode($cat['magaca']) . '" class="btn">View Workers</a>
                </div>';
            }
            ?>
        </div>
        
        <div class="add-skill">
            <a href="add_category.php">+ Ku Dar Xirfad Cusub</a>
        </div>
    </div>
    
    <footer>
        <div class="footer-content">
            <div class="footer-logo">
                <i class="fas fa-tools"></i> Farsamo<span>-Kaab</span>
            </div>
            <div class="social-links">
                <a href="https://facebook.com" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="https://wa.me/252613906775" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="mailto:mandeqi763@gmail.com" title="Email"><i class="fas fa-envelope"></i></a>
            </div>
            <p>&copy; 2026 Farsamo-Kaab</p>
            <p class="contact-info">
                <i class="fas fa-phone"></i> +252 61 390 6775 &nbsp;|&nbsp; 
                <i class="fas fa-envelope"></i> mandeqi763@gmail.com
            </p>
        </div>
    </footer>
</body>
</html>

<?php $conn->close(); ?>