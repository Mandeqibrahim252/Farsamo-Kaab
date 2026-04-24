<?php
require_once 'db.php';

$xirfadda = $_GET['xirfadda'] ?? '';
$search = $_GET['search'] ?? '';

$where = "";
if (!empty($xirfadda)) {
    $where = " WHERE xirfadda = '" . $conn->real_escape_string($xirfadda) . "'";
} elseif (!empty($search)) {
    $where = " WHERE magaca LIKE '%" . $conn->real_escape_string($search) . "%' OR xirfadda LIKE '%" . $conn->real_escape_string($search) . "%' OR degmo LIKE '%" . $conn->real_escape_string($search) . "%'";
}

$query = "SELECT * FROM farsamo_yaqaannada" . $where . " ORDER BY xirfadda, shaqo_feejignimo DESC";
$result = $conn->query($query);

$koronto_count = $conn->query("SELECT COUNT(*) as total FROM farsamo_yaqaannada WHERE xirfadda = 'Koronto-yaqaan'")->fetch_assoc()['total'];
$tuubiste_count = $conn->query("SELECT COUNT(*) as total FROM farsamo_yaqaannada WHERE xirfadda = 'Tuubiste'")->fetch_assoc()['total'];
$nadiafadda_count = $conn->query("SELECT COUNT(*) as total FROM farsamo_yaqaannada WHERE xirfadda = 'Nadafada'")->fetch_assoc()['total'];
$total_count = $koronto_count + $tuubiste_count + $nadiafadda_count;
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
            margin-bottom: 0.5rem;
            color: #ffd700;
        }

        .subtitle {
            text-align: center;
            color: #aaa;
            margin-bottom: 2rem;
        }

        .search-filter {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .search-input {
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
            border: none;
            border-radius: 50px;
            width: 300px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 2px solid rgba(233, 69, 96, 0.5);
        }

        .search-input:focus {
            outline: none;
            border-color: #e94560;
        }

        .filter-btn {
            padding: 0.8rem 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }

        .filter-btn:hover, .filter-btn.active {
            background: #e94560;
            border-color: #e94560;
        }

        .category-sections {
            max-width: 1200px;
            margin: 0 auto;
        }

        .category {
            margin-bottom: 3rem;
        }

        .category-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(255, 215, 0, 0.3);
        }

        .category-header h2 {
            color: #ffd700;
            font-size: 1.5rem;
        }

        .category-header .count {
            background: #e94560;
            padding: 0.3rem 1rem;
            border-radius: 15px;
            font-size: 0.9rem;
        }

        .workers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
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
            font-size: 1.2rem;
        }

        .worker-card .xirfadda {
            display: inline-block;
            background: #e94560;
            padding: 0.3rem 0.8rem;
            border-radius: 12px;
            font-size: 0.8rem;
            margin-bottom: 0.8rem;
        }

        .worker-card p {
            color: #ccc;
            margin: 0.4rem 0;
            font-size: 0.95rem;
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
            font-weight: bold;
        }

        .worker-card .btn-call:hover {
            transform: scale(1.02);
        }

        .no-workers {
            text-align: center;
            color: #aaa;
            padding: 2rem;
            font-size: 1.1rem;
        }

        footer {
            text-align: center;
            margin-top: 3rem;
            color: #aaa;
        }

        @media (max-width: 768px) {
            .search-filter {
                flex-direction: column;
                align-items: center;
            }
            
            .search-input {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Farsamo<span>-Kaab</span></div>
        <a href="index.html" class="back-btn">&#8592; Bogga Hore</a>
    </div>

    <h1>&#128101; Farsamo-yaqaannada</h1>
    <p class="subtitle">Farsamo-yaqaannada Soomaaliyeed oo diwan gal ah</p>

    <div class="search-filter">
        <input type="text" class="search-input" id="searchInput" placeholder="Raadi magac, degmo..." value="<?php echo htmlspecialchars($search); ?>">
        <button class="filter-btn" onclick="doSearch()">&#128269; Raadi</button>
        
        <a href="view_workers.php" class="filter-btn <?php echo empty($xirfadda) ? 'active' : ''; ?>">Dhammaan (<?php echo $total_count; ?>)</a>
        <a href="view_workers.php?xirfadda=Koronto-yaqaan" class="filter-btn <?php echo $xirfadda === 'Koronto-yaqaan' ? 'active' : ''; ?>">Koronto-yaqaan (<?php echo $koronto_count; ?>)</a>
        <a href="view_workers.php?xirfadda=Tuubiste" class="filter-btn <?php echo $xirfadda === 'Tuubiste' ? 'active' : ''; ?>">Tuubiste (<?php echo $tuubiste_count; ?>)</a>
        <a href="view_workers.php?xirfadda=Nadafada" class="filter-btn <?php echo $xirfadda === 'Nadafada' ? 'active' : ''; ?>">Nadafada (<?php echo $nadiafadda_count; ?>)</a>
    </div>

    <div class="category-sections">
        <?php
        if (!empty($xirfadda) || !empty($search)) {
            if ($result->num_rows > 0) {
                echo '<div class="workers-grid">';
                while ($row = $result->fetch_assoc()) {
                    echo '
                    <div class="worker-card">
                        <h3>' . htmlspecialchars($row['magaca']) . '</h3>
                        <span class="xirfadda">' . htmlspecialchars($row['xirfadda']) . '</span>
                        <p>&#128222; ' . htmlspecialchars($row['taleefanka']) . '</p>
                        <p>&#128205; ' . htmlspecialchars($row['degmo']) . '</p>
                        <p>&#128188; ' . $row['shaqo_feejignimo'] . ' sano oo talan</p>
                        <p>' . htmlspecialchars($row['xog_daabacan']) . '</p>
                        <a href="tel:' . htmlspecialchars($row['taleefanka']) . '" class="btn-call">&#128222; Soo Wac</a>
                    </div>';
                }
                echo '</div>';
            } else {
                echo '<p class="no-workers">Ma laha farsamo-yaqaan</p>';
            }
        } else {
            $categories = [
                'Koronto-yaqaan' => ['icon' => '⚡', 'count' => $koronto_count],
                'Tuubiste' => ['icon' => '🔧', 'count' => $tuubiste_count],
                'Nadafada' => ['icon' => '🛠️', 'count' => $nadiafadda_count]
            ];

            foreach ($categories as $cat => $info) {
                $cat_result = $conn->query("SELECT * FROM farsamo_yaqaannada WHERE xirfadda = '$cat' ORDER BY shaqo_feejignimo DESC");
                
                echo '<div class="category">';
                echo '<div class="category-header">';
                echo '<h2>' . $info['icon'] . ' ' . $cat . '</h2>';
                echo '<span class="count">' . $info['count'] . ' farsamo-yaqaan</span>';
                echo '</div>';
                
                if ($cat_result->num_rows > 0) {
                    echo '<div class="workers-grid">';
                    while ($row = $cat_result->fetch_assoc()) {
                        echo '
                        <div class="worker-card">
                            <h3>' . htmlspecialchars($row['magaca']) . '</h3>
                            <span class="xirfadda">' . htmlspecialchars($row['xirfadda']) . '</span>
                            <p>&#128222; ' . htmlspecialchars($row['taleefanka']) . '</p>
                            <p>&#128205; ' . htmlspecialchars($row['degmo']) . '</p>
                            <p>&#128188; ' . $row['shaqo_feejignimo'] . ' sano oo talan</p>
                            <p>' . htmlspecialchars($row['xog_daabacan']) . '</p>
                            <a href="tel:' . htmlspecialchars($row['taleefanka']) . '" class="btn-call">&#128222; Soo Wac</a>
                        </div>';
                    }
                    echo '</div>';
                } else {
                    echo '<p class="no-workers">Ma jiro farsamo-yaqaan</p>';
                }
                
                echo '</div>';
            }
        }
        ?>
    </div>

    <footer>
        <p>&copy; 2026 Farsamo-Kaab</p>
    </footer>

    <script>
        function doSearch() {
            const search = document.getElementById('searchInput').value.trim();
            if (search) {
                window.location.href = 'view_workers.php?search=' + encodeURIComponent(search);
            }
        }

        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                doSearch();
            }
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>