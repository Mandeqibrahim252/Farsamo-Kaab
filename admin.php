<?php
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_worker') {
        $magaca = $_POST['magaca'] ?? '';
        $xirfadda = $_POST['xirfadda'] ?? '';
        $taleefanka = $_POST['taleefanka'] ?? '';
        $email = $_POST['email'] ?? '';
        $degmo = $_POST['degmo'] ?? '';
        $shaqo = $_POST['shaqo'] ?? 0;
        $xog = $_POST['xog'] ?? '';
        
        if (!empty($magaca) && !empty($xirfadda) && !empty($taleefanka)) {
            $stmt = $conn->prepare("INSERT INTO farsamo_yaqaannada (magaca, xirfadda, taleefanka, email, degmo, shaqo_feejignimo, xog_daabacan) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssis", $magaca, $xirfadda, $taleefanka, $email, $degmo, $shaqo, $xog);
            
            if ($stmt->execute()) {
                $message = '<div class="success">✅ Farsamo-yaqaan: ' . htmlspecialchars($magaca) . ' waa la diwan galay!</div>';
            } else {
                $message = '<div class="error">❌ Khamaad: ' . $conn->error . '</div>';
            }
            $stmt->close();
        } else {
            $message = '<div class="error">❌ Fadlan buuxi magaca, xirfadda, iyo taleefanka</div>';
        }
    }
    
    if ($action === 'toggle_registration') {
        $allow = $_POST['allow_registration'] ?? 0;
        $conn->query("UPDATE settings SET value = $allow WHERE setting = 'allow_registration'");
        $message = $allow ? '<div class="success">✅ Diiwan galid waa ogolaanayaa!</div>' : '<div class="error">❌ Diiwan galid waa xiran!</div>';
    }
}

$allow_reg = $conn->query("SELECT value FROM settings WHERE setting = 'allow_registration'")->fetch_assoc()['value'] ?? 0;
$categories = $conn->query("SELECT * FROM xirfadaha ORDER BY id ASC");
$stats = [
    'total' => $conn->query("SELECT COUNT(*) as total FROM farsamo_yaqaannada")->fetch_assoc()['total'],
    'koronto' => $conn->query("SELECT COUNT(*) as total FROM farsamo_yaqaannada WHERE xirfadda = 'Koronto-yaqaan'")->fetch_assoc()['total'],
    'tuubiste' => $conn->query("SELECT COUNT(*) as total FROM farsamo_yaqaannada WHERE xirfadda = 'Tuubiste'")->fetch_assoc()['total'],
    'nadiafadda' => $conn->query("SELECT COUNT(*) as total FROM farsamo_yaqaannada WHERE xirfadda = 'Nadiafadda'")->fetch_assoc()['total']
];
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maareynta - Farsamo-Kaab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; color: #fff; }
        header { background: linear-gradient(90deg, #e94560, #0f3460); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.8rem; font-weight: bold; }
        .logo span { color: #ffd700; }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        h1 { color: #ffd700; text-align: center; margin-bottom: 0.5rem; }
        .subtitle { text-align: center; color: #aaa; margin-bottom: 2rem; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-box { background: rgba(255,255,255,0.05); border-radius: 15px; padding: 1.5rem; text-align: center; }
        .stat-box .number { font-size: 2rem; color: #ffd700; font-weight: bold; }
        .stat-box .label { color: #aaa; }
        
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
        @media (max-width: 800px) { .grid { grid-template-columns: 1fr; } }
        
        .card { background: rgba(255,255,255,0.05); border-radius: 20px; padding: 2rem; border: 1px solid rgba(255,255,255,0.1); }
        .card h2 { color: #ffd700; margin-bottom: 1.5rem; border-bottom: 2px solid rgba(255,215,0,0.3); padding-bottom: 0.5rem; }
        
        .toggle { display: flex; align-items: center; justify-content: space-between; padding: 1rem; background: rgba(255,255,255,0.05); border-radius: 10px; margin-bottom: 1rem; }
        .toggle .info h3 { color: #fff; margin-bottom: 0.3rem; }
        .toggle .info p { color: #aaa; font-size: 0.9rem; }
        .switch { position: relative; width: 60px; height: 30px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: #666; transition: 0.3s; border-radius: 30px; }
        .slider:before { position: absolute; content: ""; height: 22px; width: 22px; left: 4px; bottom: 4px; background: #fff; transition: 0.3s; border-radius: 50%; }
        input:checked + .slider { background: #25D366; }
        input:checked + .slider:before { transform: translateX(30px); }
        
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; color: #ccc; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 1rem; border-radius: 10px; border: 2px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: #fff; font-size: 1rem; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #e94560; }
        .btn { padding: 1rem 2rem; background: linear-gradient(90deg,#e94560,#ff6b6b); color: #fff; border: none; border-radius: 10px; font-size: 1rem; cursor: pointer; width: 100%; transition: transform 0.3s; }
        .btn:hover { transform: scale(1.02); }
        
        .success { background: rgba(0,255,0,0.1); border: 2px solid #0f0; color: #0f0; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center; }
        .error { background: rgba(255,0,0,0.1); border: 2px solid #f00; color: #f00; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center; }
        
        .workers-list { max-height: 400px; overflow-y: auto; }
        .worker-item { display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: rgba(255,255,255,0.05); border-radius: 10px; margin-bottom: 0.5rem; }
        .worker-item .info h4 { color: #ffd700; }
        .worker-item .info p { color: #aaa; font-size: 0.85rem; }
        .worker-item .actions a { padding: 0.5rem 1rem; background: #e94560; color: #fff; text-decoration: none; border-radius: 5px; font-size: 0.85rem; }
        
        .back-btn { padding: 0.8rem 1.5rem; background: linear-gradient(90deg, #e94560, #ff6b6b); color: #fff; text-decoration: none; border-radius: 25px; }
    </style>
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-cogs"></i> Maareynta<span>-Kaab</span></div>
        <a href="index.html" class="back-btn"><i class="fas fa-home"></i> Bogga Hore</a>
    </header>
    
    <div class="container">
        <h1><i class="fas fa-cogs"></i> Maareynta</h1>
        <p class="subtitle">Khalo farsamo-yaqaannada oo aad u isticmaasho</p>
        
        <?php echo $message; ?>
        
        <div class="stats-grid">
            <div class="stat-box">
                <div class="number"><?php echo $stats['total']; ?></div>
                <div class="label">Guud</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $stats['koronto']; ?></div>
                <div class="label">Koronto</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $stats['tuubiste']; ?></div>
                <div class="label">Tuubiste</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $stats['nadiafadda']; ?></div>
                <div class="label">Nadiafadda</div>
            </div>
        </div>
        
        <div class="grid">
            <div class="card">
                <h2><i class="fas fa-user-plus"></i> Ku Dar Farsamo-yaqaan</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add_worker">
                    <div class="form-group">
                        <label>Magaca *</label>
                        <input type="text" name="magaca" placeholder="Magaca farsamo-yaqaanka" required>
                    </div>
                    <div class="form-group">
                        <label>Xirfadda *</label>
                        <select name="xirfadda" required>
                            <option value="">- Dooro -</option>
                            <?php
                            $categories->data_seek(0);
                            while ($cat = $categories->fetch_assoc()) {
                                echo '<option value="' . htmlspecialchars($cat['magaca']) . '">' . htmlspecialchars($cat['icon'] . ' ' . $cat['magaca']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Taleefanka *</label>
                        <input type="tel" name="taleefanka" placeholder="0612345678" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="email@example.com">
                    </div>
                    <div class="form-group">
                        <label>Degmo</label>
                        <input type="text" name="degmo" placeholder="Mogadishu">
                    </div>
                    <div class="form-group">
                        <label>Shaqo (sano)</label>
                        <input type="number" name="shaqo" placeholder="0" min="0" value="0">
                    </div>
                    <div class="form-group">
                        <label>Xog Dheeri ah</label>
                        <textarea name="xog" rows="2" placeholder="Faafinta..."></textarea>
                    </div>
                    <button type="submit" class="btn"><i class="fas fa-plus"></i> Ku Dar</button>
                </form>
            </div>
            
            <div class="card">
                <h2><i class="fas fa-cog"></i> Settings</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="toggle_registration">
                    <div class="toggle">
                        <div class="info">
                            <h3>Diiwan Galid</h3>
                            <p>U ogolow farsamo-yaqaannada inay diwan galaan</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" name="allow_registration" value="1" <?php echo $allow_reg ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <span class="slider"></span>
                        </label>
                    </div>
                </form>
                
                <h2 style="margin-top: 2rem;"><i class="fas fa-users"></i> Farsamo-yaqaannada</h2>
                <div class="workers-list">
                    <?php
                    $workers = $conn->query("SELECT * FROM farsamo_yaqaannada ORDER BY id DESC LIMIT 10");
                    while ($w = $workers->fetch_assoc()) {
                        echo '
                        <div class="worker-item">
                            <div class="info">
                                <h4>' . htmlspecialchars($w['magaca']) . '</h4>
                                <p>' . htmlspecialchars($w['xirfadda']) . ' | ' . htmlspecialchars($w['taleefanka']) . '</p>
                            </div>
                        </div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>