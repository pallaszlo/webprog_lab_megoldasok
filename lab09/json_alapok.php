<?php
// JSON alapok: json_encode és json_decode - MEGOLDÁS
require_once 'src/Database.php';
require_once 'src/helpers.php';

$pdo = Database::getConnection();

// 1. Az adatbázis-sorokból JSON
$rows = $pdo->query('SELECT id, name, major, gpa, enrollment_year FROM students ORDER BY name')->fetchAll();
$json = json_encode(array_map('formatStudent', $rows), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

// 2. JSON-ból PHP tömb
$text = '{"name": "Teszt Elek", "major": "Marketing", "gpa": 8.5, "courses": ["Statisztika", "Marketing alapjai"]}';
$student = json_decode($text, true);
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>JSON alapok</title></head>
<body>
    <h2>json_encode: a hallgatók JSON-ban</h2>
    <pre><?= htmlspecialchars($json) ?></pre>

    <h2>json_decode: egy JSON szöveg feldolgozva</h2>
    <p><?= htmlspecialchars($student['name']) ?> (<?= htmlspecialchars($student['major']) ?>), átlag: <?= $student['gpa'] ?></p>
    <ul>
        <?php foreach ($student['courses'] as $course): ?>
            <li><?= htmlspecialchars($course) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
