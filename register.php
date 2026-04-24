<?php
require_once 'db.php';

$message = '';
$registration_closed = false;

$allow = $conn->query("SELECT value FROM settings WHERE setting = 'allow_registration'")->fetch_assoc()['value'] ?? 0;
if (!$allow) {
    $registration_closed = true;
    $message = '<div class="error">❌ Diiwan galid waa xiran! Ma diwan gali kartid hadda.</div>';
}

$xirfadaha = $conn->query("SELECT * FROM xirfadaha ORDER BY magaca ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register']) && !$registration_closed) {
    $magaca = $_POST['magaca'] ?? '';
    $xirfadda = $_POST['xirfadda'] ?? '';
    $taleefanka = $_POST['taleefanka'] ?? '';
    $email = $_POST['email'] ?? '';
    $degmo = $_POST['degmo'] ?? '';
    $shaqo = $_POST['shaqo'] ?? 0;
    $xog = $_POST['xog'] ?? '';
    
    $sawir = '';
    if (isset($_FILES['sawir']) && $_FILES['sawir']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['sawir']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $sawir = uniqid('worker_') . '.' . $ext;
            move_uploaded_file($_FILES['sawir']['tmp_name'], 'uploads/' . $sawir);
        }
    }

    if (!empty($magaca) && !empty($xirfadda) && !empty($taleefanka)) {
        $stmt = $conn->prepare("INSERT INTO farsamo_yaqaannada (magaca, xirfadda, taleefanka, email, degmo, shaqo_feejignimo, xog_daabacan, sawir) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssiss", $magaca, $xirfadda, $taleefanka, $email, $degmo, $shaqo, $xog, $sawir);
        
        if ($stmt->execute()) {
            $message = '<div class="success">✅ Waad diwan galisey! Farsamo-yaqaan: ' . htmlspecialchars($magaca) . ' waa la kaydiyay sistema.</div>';
        } else {
            $message = '<div class="error">❌ Khamaad: ' . $conn->error . '</div>';
        }
        $stmt->close();
    } else {
        $message = '<div class="error">❌ Fadlan buuxi xogta amaqanka, xirfadda, iyo taleefanka</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diiwan Galid - Farsamo-Kaab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .container { max-width: 600px; margin: 0 auto; padding: 3rem 2rem; }
        h1 { color: #ffd700; text-align: center; margin-bottom: 0.5rem; }
        .subtitle { text-align: center; color: #aaa; margin-bottom: 2rem; }
        
        .form-box { background: rgba(255,255,255,0.05); border-radius: 20px; padding: 2rem; border: 1px solid rgba(255,255,255,0.1); }
        .form-box label { display: block; margin-bottom: 0.5rem; color: #ccc; font-size: 1rem; }
        .form-box label span { color: #e94560; }
        .form-box input, .form-box select, .form-box textarea { width: 100%; padding: 1rem; margin-bottom: 1.5rem; border-radius: 10px; border: 2px solid rgba(255,255,255,0.2); background: #000; color: #fff; font-size: 1rem; }
        .form-box input:focus, .form-box select:focus, .form-box textarea:focus { outline: none; border-color: #e94560; }
        .form-box select option { background: #000; color: #fff; }
        .form-box input::placeholder, .form-box textarea::placeholder { color: #777; }
        .form-box button { width: 100%; padding: 1.2rem; background: linear-gradient(90deg,#e94560,#ff6b6b); color: #fff; border: none; border-radius: 10px; font-size: 1.2rem; font-weight: bold; cursor: pointer; transition: all 0.3s; }
        .form-box button:hover { transform: scale(1.02); box-shadow: 0 10px 30px rgba(233,69,96,0.4); }
        
        .success { background: rgba(0,255,0,0.1); border: 2px solid #0f0; color: #0f0; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; text-align: center; font-size: 1.1rem; }
        .error { background: rgba(255,0,0,0.1); border: 2px solid #f00; color: #f00; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; text-align: center; }
        
        .info-box { background: rgba(255,215,0,0.1); border: 2px solid #ffd700; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; }
        .info-box h3 { color: #ffd700; margin-bottom: 0.5rem; }
        .info-box p { color: #ccc; line-height: 1.6; }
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
                <li><a href="register.php"><i class="fas fa-user-plus"></i> So Biir</a></li>
            </ul>
        </nav>
        <a href="register.php" class="btn-register"><i class="fas fa-user-plus"></i> So Biir</a>
    </header>
    
    <div class="container">
        <h1><i class="fas fa-user-plus"></i> Diiwan Galid</h1>
        <p class="subtitle">Iska diwan geli oo farsamo-yaqaan noqdo</p>

        <div class="info-box">
            <h3><i class="fas fa-info-circle"></i> Macluumad</h3>
            <p>Markaad diwan gasho, farsamo-yaqaanada Soomaaliyeed oo kale waxay arki karaan xogtaada iyo xirfaddaada. Macaamiilasha waxay kugu soo waci doonaan marka ay u baahan yihiin.</p>
        </div>

        <?php echo $message; ?>

        <div class="form-box" <?php echo $registration_closed ? 'style="opacity:0.5; pointer-events:none;"' : ''; ?>>
            <form method="POST">
                <label>Magaca <span>*</span></label>
                <input type="text" name="magaca" placeholder="Magacaada oo buuxda" required>

                <label>Xirfadda <span>*</span></label>
                <select name="xirfadda" required>
                    <option value="">- Dooro xirfadda -</option>
                    <?php
                    $xirfadaha->data_seek(0);
                    while ($cat = $xirfadaha->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($cat['magaca']); ?>"><?php echo htmlspecialchars($cat['icon'] . ' ' . $cat['magaca']); ?></option>
                    <?php endwhile; ?>
                </select>

                <label>Taleefanka <span>*</span></label>
                <input type="tel" name="taleefanka" placeholder="Taleefanka (mis: 0612345678)" required>

                <label>Email</label>
                <input type="email" name="email" placeholder="Email (optional)">

                <label>Degmo</label>
                <input type="text" name="degmo" placeholder="Degmada aad joogto">

                <label>Shaqo Talano (sano)</label>
                <input type="number" name="shaqo" placeholder="Intee sano oo talan" min="0" value="0">

                <label>Sawirka (Photo)</label>
                <input type="file" name="sawir" accept="image/*">

                <label>Xog Dheeri ah</label>
                <textarea name="xog" rows="3" placeholder="Ku saabsan xirfaddaada..."></textarea>

                <button type="submit" name="register"><i class="fas fa-user-plus"></i> Diwan Galid</button>
            </form>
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