<?php
require_once 'db.php';

$query = "SELECT * FROM xirfadaha ORDER BY id ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farsamo-yaqaannada - Farsamo-Kaab</title>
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

        .nav-links {
            display: flex;
            gap: 1rem;
        }

        .back-btn, .add-btn {
            padding: 0.8rem 1.5rem;
            background: linear-gradient(90deg, #e94560, #ff6b6b);
            color: #fff;
            text-decoration: none;
            border-radius: 25px;
            border: none;
            cursor: pointer;
            font-size: 1rem;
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

        .search-box {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .search-box input {
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
            border: none;
            border-radius: 50px;
            width: 300px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 2px solid rgba(233, 69, 96, 0.5);
        }

        .search-box input:focus {
            outline: none;
            border-color: #e94560;
        }

        .search-box button {
            padding: 0.8rem 1.5rem;
            background: #e94560;
            color: #fff;
            border: none;
            border-radius: 50px;
            cursor: pointer;
        }

        .category-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .category-section {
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

        .no-workers {
            text-align: center;
            color: #aaa;
            padding: 2rem;
            background: rgba(255,255,255,0.03);
            border-radius: 10px;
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
        <div class="logo"><i class="fas fa-tools"></i> Farsamo<span>-Kaab</span></div>
        <div class="nav-links">
            <a href="add_category.php" class="add-btn"><i class="fas fa-plus"></i> Ku Dar Xirfad</a>
            <a href="index.html" class="back-btn"><i class="fas fa-home"></i> Bogga Hore</a>
        </div>
    </div>

    <h1><i class="fas fa-users"></i> Farsamo-yaqaannada</h1>
    <p class="subtitle">Farsamo-yaqaannada Soomaaliyeed oo diwan gal ah</p>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Raadi magac, degmo...">
        <button onclick="doSearch()">&#128269; Raadi</button>
    </div>

    <div class="category-container">
        <?php
        while ($category = $result->fetch_assoc()) {
            $cat = $category['magaca'];
            $icon = $category['icon'];
            
            $count_result = $conn->query("SELECT COUNT(*) as total FROM farsamo_yaqaannada WHERE xirfadda = '$cat'");
            $count = $count_result->fetch_assoc()['total'];
            
            $workers_result = $conn->query("SELECT * FROM farsamo_yaqaannada WHERE xirfadda = '$cat' ORDER BY shaqo_feejignimo DESC");
            
            echo '<div class="category-section">';
            echo '<div class="category-header">';
            echo '<h2>' . $icon . ' ' . htmlspecialchars($cat) . '</h2>';
            echo '<span class="count">' . $count . ' farsamo-yaqaan</span>';
            echo '</div>';
            
            if ($workers_result->num_rows > 0) {
                echo '<div class="workers-grid">';
                while ($worker = $workers_result->fetch_assoc()) {
                    echo '
                    <div class="worker-card">
                        <h3>' . htmlspecialchars($worker['magaca']) . '</h3>
                        <span class="xirfadda">' . htmlspecialchars($worker['xirfadda']) . '</span>
                        <p>&#128222; ' . htmlspecialchars($worker['taleefanka']) . '</p>
                        <p>&#128205; ' . htmlspecialchars($worker['degmo']) . '</p>
                        <p>&#128188; ' . $worker['shaqo_feejignimo'] . ' sano oo talan</p>
                        <p>' . htmlspecialchars($worker['xog_daabacan']) . '</p>
                        <a href="tel:' . htmlspecialchars($worker['taleefanka']) . '" class="btn-call">&#128222; Soo Wac</a>
                    </div>';
                }
                echo '</div>';
            } else {
                echo '<p class="no-workers">Ma jiro farsamo-yaqaan</p>';
            }
            
            echo '</div>';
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
                window.location.href = 'search.php?q=' + encodeURIComponent(search);
            }
        }

        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') doSearch();
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>