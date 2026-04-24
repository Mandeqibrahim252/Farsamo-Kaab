<?php
require_once 'db.php';

$searchTerm = $_GET['q'] ?? '';
$searchTerm = trim($searchTerm);

$html_output = <<<'HTML'
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Natiijada Raadinta - Farsamo-Kaab</title>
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
            transition: transform 0.3s;
        }

        .back-btn:hover {
            transform: scale(1.05);
        }

        h1 {
            text-align: center;
            margin-bottom: 2rem;
            color: #ffd700;
        }

        .search-form {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
        }

        .search-form input {
            padding: 1rem 1.5rem;
            font-size: 1.1rem;
            border: none;
            border-radius: 50px;
            width: 350px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 2px solid rgba(233, 69, 96, 0.5);
        }

        .search-form input:focus {
            outline: none;
            border-color: #e94560;
        }

        .search-form button {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            border: none;
            border-radius: 50px;
            background: linear-gradient(90deg, #e94560, #ff6b6b);
            color: #fff;
            cursor: pointer;
        }

        .results {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            max-width: 1000px;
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
        }

        .worker-card h3 {
            color: #ffd700;
            margin-bottom: 0.5rem;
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

        .worker-card .btn-contact {
            display: block;
            text-align: center;
            margin-top: 1rem;
            padding: 0.8rem;
            background: linear-gradient(90deg, #e94560, #ff6b6b);
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
        }

        .no-results {
            text-align: center;
            color: #aaa;
            font-size: 1.2rem;
            grid-column: 1 / -1;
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
        <a href="index.html" class="back-btn">&#8592; Ku noqo</a>
    </div>

    <h1>&#128269; Natiijada Raadinta</h1>
HTML;

$html_output .= '
    <form class="search-form" action="search.php" method="GET">
        <input type="text" name="q" value="' . htmlspecialchars($searchTerm) . '" placeholder="Raadi farsamo-yaqaanka..." required>
        <button type="submit">Raadi</button>
    </form>
';

if ($searchTerm) {
    $stmt = $conn->prepare("SELECT id, magaca, xirfadda, taleefanka, degmo, shaqo_feejignimo, xog_daabacan 
                          FROM farsamo_yaqaannada 
                          WHERE magaca LIKE ? OR xirfadda LIKE ? OR degmo LIKE ?
                          ORDER BY shaqo_feejignimo DESC");
    $searchPattern = "%$searchTerm%";
    $stmt->bind_param("sss", $searchPattern, $searchPattern, $searchPattern);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $html_output .= '<div class="results">';
        while ($row = $result->fetch_assoc()) {
            $html_output .= '
            <div class="worker-card">
                <h3>' . htmlspecialchars($row['magaca']) . '</h3>
                <span class="xirfadda">' . htmlspecialchars($row['xirfadda']) . '</span>
                <p>&#128222; ' . htmlspecialchars($row['taleefanka']) . '</p>
                <p>&#128205; ' . htmlspecialchars($row['degmo']) . '</p>
                <p>&#128188; ' . $row['shaqo_feejignimo'] . ' sano oo talan</p>
                <p>' . htmlspecialchars($row['xog_daabacan']) . '</p>
                <a href="tel:' . htmlspecialchars($row['taleefanka']) . '" class="btn-contact">Soo Wac</a>
            </div>';
        }
        $html_output .= '</div>';
    } else {
        $html_output .= '<div class="results">
            <p class="no-results">&#128533; Ma laha farsamo-yaqaan oo la mid ah "' . htmlspecialchars($searchTerm) . '"</p>
        </div>';
    }
    $stmt->close();
} else {
    $html_output .= '<div class="results">
        <p class="no-results">Fadlan qor magaca ama xirfadda aad rabto!</p>
    </div>';
}

$html_output .= '
    <footer>
        <p>&copy; 2026 Farsamo-Kaab</p>
    </footer>
</body>
</html>';

echo $html_output;

$conn->close();
?>