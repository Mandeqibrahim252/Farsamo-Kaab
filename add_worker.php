<?php
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_worker'])) {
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
            $message = '<p style="color:green">✅ Farsamo-yaqaan: ' . htmlspecialchars($magaca) . ' waa la diwan galay!</p>';
        } else {
            $message = '<p style="color:red">❌ Khamaad: ' . $conn->error . '</p>';
        }
        $stmt->close();
    } else {
        $message = '<p style="color:red">❌ Fadlan buuxi xogta amaqanka, xirfadda, iyo taleefanka</p>';
    }
}

$query = "SELECT * FROM farsamo_yaqaannada ORDER BY taariikh_daabac DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maareynta Farsamo-yaqaannada - Farsamo-Kaab</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            color: #fff;
            padding: 2rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .logo span {
            color: #ffd700;
        }

        .back-btn {
            padding: 0.8rem 1.5rem;
            background: linear-gradient(90deg, #e94560, #ff6b6b);
            color: #fff;
            text-decoration: none;
            border-radius: 25px;
        }

        h1 {
            text-align: center;
            margin-bottom: 1rem;
            color: #ffd700;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .add-form {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: fit-content;
        }

        .add-form h2 {
            color: #ffd700;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .add-form label {
            display: block;
            margin-bottom: 0.5rem;
            color: #ccc;
        }

        .add-form input,
        .add-form select,
        .add-form textarea {
            width: 100%;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-size: 1rem;
        }

        .add-form input:focus,
        .add-form select:focus,
        .add-form textarea:focus {
            outline: none;
            border-color: #e94560;
        }

        .add-form button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(90deg, #e94560, #ff6b6b);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .add-form button:hover {
            transform: scale(1.02);
        }

        .workers-list {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .workers-list h2 {
            color: #ffd700;
            margin-bottom: 1.5rem;
        }

        .worker-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            border-left: 4px solid #e94560;
        }

        .worker-item .name {
            color: #ffd700;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .worker-item .xirfadda {
            display: inline-block;
            background: #e94560;
            padding: 0.2rem 0.8rem;
            border-radius: 10px;
            font-size: 0.8rem;
            margin: 0.5rem 0;
        }

        .worker-item p {
            color: #ccc;
            margin: 0.3rem 0;
            font-size: 0.9rem;
        }

        .no-workers {
            text-align: center;
            color: #aaa;
            padding: 2rem;
        }

        @media (max-width: 900px) {
            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Farsamo<span>-Kaab</span></div>
        <a href="index.html" class="back-btn">&#8592; Bogga Hore</a>
    </div>

    <h1>&#9881; Maareynta Farsamo-yaqaannada</h1>

    <?php echo $message; ?>

    <div class="container">
        <div class="add-form">
            <h2>&#10010; Ku Dar Farsamo-yaqaan</h2>
            <form method="POST">
                <label>Magaca *</label>
                <input type="text" name="magaca" placeholder="Magaca farsamo-yaqaanka" required>

                <label>Xirfadda *</label>
                <select name="xirfadda" required>
                    <option value="">- Dooro xirfadda -</option>
                    <option value="Koronto-yaqaan">Koronto-yaqaan</option>
                    <option value="Tuubiste">Tuubiste</option>
                    <option value="Nadiafadda">Nadiafadda</option>
                </select>

                <label>Taleefanka *</label>
                <input type="tel" name="taleefanka" placeholder="Taleefanka" required>

                <label>Email</label>
                <input type="email" name="email" placeholder="Email (optional)">

                <label>Degmo</label>
                <input type="text" name="degmo" placeholder="Degmada">

                <label>Shaqo Talano (sano)</label>
                <input type="number" name="shaqo" placeholder="Tirada sanooyinka" min="0" value="0">

                <label>Xog Dheeri ah</label>
                <textarea name="xog" placeholder="Faafinta xirfadda..."></textarea>

                <button type="submit" name="add_worker">&#10010; Dar Farsamo-yaqaan</button>
            </form>
        </div>

        <div class="workers-list">
            <h2>&#128101; Farsamo-yaqaannada (<?php echo $result->num_rows; ?>)</h2>
            
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '
                    <div class="worker-item">
                        <div class="name">' . htmlspecialchars($row['magaca']) . '</div>
                        <span class="xirfadda">' . htmlspecialchars($row['xirfadda']) . '</span>
                        <p>&#128222; ' . htmlspecialchars($row['taleefanka']) . '</p>
                        <p>&#128205; ' . htmlspecialchars($row['degmo']) . '</p>
                        <p>&#128188; ' . $row['shaqo_feejignimo'] . ' sano oo talan</p>
                        <p>' . htmlspecialchars($row['xog_daabacan']) . '</p>
                    </div>';
                }
            } else {
                echo '<p class="no-workers">Ma jiro farsamo-yaqaan</p>';
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>