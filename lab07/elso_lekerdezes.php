<?php
// Az első PHP-s lekérdezés - MEGOLDÁS
require_once 'src/Database.php';
require_once 'helpers.php';

$pdo  = Database::getConnection();
$rows = $pdo->query('SELECT name, major FROM students ORDER BY name')->fetchAll();
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>Első lekérdezés</title></head>
<body>
    <h1>Hallgatók</h1>
    <ul>
        <?php foreach ($rows as $r): ?>
            <li><?= htmlspecialchars($r['name']) ?> (<?= htmlspecialchars($r['major']) ?>)</li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
