<?php
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $magaca = $_POST['magaca'] ?? '';
    $icon = $_POST['icon'] ?? '🔧';
    $faafinta = $_POST['faafinta'] ?? '';

    if (!empty($magaca)) {
        $stmt = $conn->prepare("INSERT INTO xirfadaha (magaca, icon, faafinta) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $magaca, $icon, $faafinta);
        
        if ($stmt->execute()) {
            $stmt->close();
            
            $conn->query("ALTER TABLE xirfadaha ADD COLUMN IF NOT EXISTS magaca VARCHAR(100) NULL");
            $conn->query("ALTER TABLE farsamo_yaqaannada ADD COLUMN IF NOT EXISTS xirfadda VARCHAR(50) NULL");
            
            $message = '<div class="success">✅ Xirfadda: ' . htmlspecialchars($magaca) . ' waa la keydiyay!</div>';
        } else {
            $message = '<div class="error">❌ Khamaad: Xirfadda '. htmlspecialchars($magaca) .' hore ayaa jirta!</div>';
        }
    } else {
        $message = '<div class="error">❌ Fadlan qor magaca xirfadda</div>';
    }
}

$result = $conn->query("SELECT * FROM xirfadaha ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ku Dar Xirfad - Farsamo-Kaab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 2rem;
            color: #ffd700;
        }

        .form-box {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 2rem;
        }

        .form-box label {
            display: block;
            margin-bottom: 0.5rem;
            color: #ccc;
        }

        .form-box input,
        .form-box select,
        .form-box textarea {
            width: 100%;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 10px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-size: 1rem;
        }

        .form-box input:focus,
        .form-box textarea:focus {
            outline: none;
            border-color: #e94560;
        }

        .form-box button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(90deg, #e94560, #ff6b6b);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            cursor: pointer;
        }

        .success {
            background: rgba(0, 255, 0, 0.1);
            border: 2px solid #0f0;
            color: #0f0;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .error {
            background: rgba(255, 0, 0, 0.1);
            border: 2px solid #f00;
            color: #f00;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .existing-cats {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .existing-cats h2 {
            color: #ffd700;
            margin-bottom: 1.5rem;
        }

        .cat-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .cat-item .icon {
            font-size: 1.5rem;
        }

        .cat-item .name {
            font-size: 1.2rem;
            color: #ffd700;
        }

        .cat-item .desc {
            color: #aaa;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo"><i class="fas fa-tools"></i> Farsamo<span>-Kaab</span></div>
        <a href="view_all.php" class="back-btn"><i class="fas fa-arrow-left"></i> Ku noqo</a>
    </div>

    <div class="container">
        <h1>+ Ku Dar Xirfad Cusub</h1>

        <?php echo $message; ?>

        <div class="form-box">
            <form method="POST">
                <label>Magaca Xirfadda</label>
                <input type="text" name="magaca" placeholder="ex: Sadaf-bixiye, Dhismaha, Alxayd..." required>

                <label>Icon (Calaamada)</label>
                <input type="text" name="icon" placeholder="ex: ⚡ 🔧 🛠️" value="🔧">

                <label>Faafinta</label>
                <textarea name="faafinta" rows="3" placeholder="Sharaxida xirfadda..."></textarea>

                <button type="submit" name="add_category">+ Ku Dar Xirfad</button>
            </form>
        </div>

        <div class="existing-cats">
            <h2>Xirfadaha JIRA</h2>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '
                    <div class="cat-item">
                        <span class="icon">' . htmlspecialchars($row['icon']) . '</span>
                        <div>
                            <div class="name">' . htmlspecialchars($row['magaca']) . '</div>
                            <div class="desc">' . htmlspecialchars($row['faafinta']) . '</div>
                        </div>
                    </div>';
                }
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>