<?php
require_once 'db.php';

$query = "SELECT * FROM farsamo_yaqaannada ORDER BY xirfadda, shaqo_feejignimo DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farsamo-yaqaannada - Farsamo-Kaab</title>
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
            margin-bottom: 2rem;
            color: #ffd700;
        }

        .filters {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.8rem 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-btn:hover, .filter-btn.active {
            background: #e94560;
            border-color: #e94560;
        }

        .results {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .worker-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .worker-card:hover {
            transform: translateY(-5px);
            border-color: #e94560;
            box-shadow: 0 10px 30px rgba(233, 69, 96, 0.2);
        }

        .worker-card h3 {
            color: #ffd700;
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .worker-card .xirfadda {
            display: inline-block;
            background: #e94560;
            padding: 0.3rem 1rem;
            border-radius: 15px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .worker-card p {
            color: #ccc;
            margin: 0.5rem 0;
        }

        .worker-card .btn-call {
            display: block;
            text-align: center;
            margin-top: 1rem;
            padding: 0.8rem;
            background: linear-gradient(90deg, #e94560, #ff6b6b);
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            transition: transform 0.3s;
        }

        .worker-card .btn-call:hover {
            transform: scale(1.02);
        }

        .no-results {
            text-align: center;
            color: #aaa;
            font-size: 1.2rem;
            grid-column: 1 / -1;
            padding: 3rem;
        }

        .stats {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .stat {
            background: rgba(255, 255, 255, 0.05);
            padding: 1rem 2rem;
            border-radius: 10px;
            text-align: center;
        }

        .stat .number {
            font-size: 2rem;
            color: #ffd700;
            font-weight: bold;
        }

        .stat .label {
            color: #aaa;
        }

        footer {
            text-align: center;
            margin-top: 3rem;
            color: #aaa;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Farsamo<span>-Kaab</span></div>
        <a href="index.html" class="back-btn">&#8592; Bogga Hore</a>
    </div>

    <h1>&#128101; Farsamo-yaqaannada Available</h1>

    <div class="stats">
        <div class="stat">
            <div class="number"><?php echo $result->num_rows; ?></div>
            <div class="label">Guud</div>
        </div>
    </div>

    <div class="filters">
        <button class="filter-btn active" onclick="filterAll()">Dhammaan</button>
        <button class="filter-btn" onclick="filterXirfadda('Koronto-yaqaan')">Koronto-yaqaan</button>
        <button class="filter-btn" onclick="filterXirfadda('Tuubiste')">Tuubiste</button>
        <button class="filter-btn" onclick="filterXirfadda('Nadiafadda')">Nadiafadda</button>
    </div>

    <div class="results" id="results">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="worker-card" data-xirfadda="' . $row['xirfadda'] . '">
                    <h3>' . htmlspecialchars($row['magaca']) . '</h3>
                    <span class="xirfadda">' . htmlspecialchars($row['xirfadda']) . '</span>
                    <p>&#128222; ' . htmlspecialchars($row['taleefanka']) . '</p>
                    <p>&#128205; ' . htmlspecialchars($row['degmo']) . '</p>
                    <p>&#128188; ' . $row['shaqo_feejignimo'] . ' sano oo talan</p>
                    <p>' . htmlspecialchars($row['xog_daabacan']) . '</p>
                    <a href="tel:' . htmlspecialchars($row['taleefanka']) . '" class="btn-call">Soo Wac</a>
                </div>';
            }
        } else {
            echo '<p class="no-results">Ma jiro farsamo-yaqaan</p>';
        }
        ?>
    </div>

    <footer>
        <p>&copy; 2026 Farsamo-Kaab</p>
    </footer>

    <script>
        function filterXirfadda(xirfadda) {
            const cards = document.querySelectorAll('.worker-card');
            const buttons = document.querySelectorAll('.filter-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            cards.forEach(card => {
                if (card.dataset.xirfadda === xirfadda) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function filterAll() {
            const cards = document.querySelectorAll('.worker-card');
            const buttons = document.querySelectorAll('.filter-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            cards.forEach(card => {
                card.style.display = 'block';
            });
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>