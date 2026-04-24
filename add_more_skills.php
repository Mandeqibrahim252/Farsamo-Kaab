<?php
require_once 'db.php';

$new_skills = [
    ['Dhismaha', '🏗️', 'Dhismaha guryaha iyo sharciyada'],
    ['Alxayd', '🔨', 'Alxayd iyo dayrinta guryaha'],
    ['Biyo', '💧', 'Biyaha iyo howshu biyaha'],
    ['Shidhka', '🎨', 'Shidhka iyo dayrinta'],
    ['Khadka', '📞', 'Khadka iyo internetka'],
    ['Mooto', '🚗', 'Mooto iyo baarki'],
    ['Cusbitaal', '🏥', 'Cusbitaalka iyo caafimaadka'],
    ['Madrasa', '📚', 'Madrasada iyo wax-barashada']
];

foreach ($new_skills as $skill) {
    $conn->query("INSERT IGNORE INTO xirfadaha (magaca, icon, faafinta) VALUES ('" . $skill[0] . "', '" . $skill[1] . "', '" . $skill[2] . "')");
}

echo "✅ " . count($new_skills) . " xirfad cusub ayaa la geliyay!";

$conn->close();
?>