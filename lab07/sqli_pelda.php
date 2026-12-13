<?php
// SQL-injection kipróbálása: összefűzött SQL (rossz) és prepared statement (jó) - MEGOLDÁS
require_once 'src/Database.php';
require_once 'helpers.php';

$pdo  = Database::getConnection();
$name = $_GET['name'] ?? '';

$unsafeSql = '';
$unsafeRows = [];
$unsafeError = '';
$safeRows = [];

if ($name !== '') {
    // ROSSZ: a felhasználó szövege közvetlenül az SQL-be kerül
    $unsafeSql = "SELECT name, major FROM students WHERE name = '" . $name . "'";
    try {
        $unsafeRows = $pdo->query($unsafeSql)->fetchAll();
    } catch (PDOException $e) {
        $unsafeError = $e->getMessage();
    }

    // JÓ: a szöveg adatként kerül a lekérdezésbe, soha nem értelmeződik SQL-kódként
    $stmt = $pdo->prepare('SELECT name, major FROM students WHERE name = :name');
    $stmt->execute([':name' => $name]);
    $safeRows = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>SQL-injection</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 0 12px; }
        .bad  { border: 2px solid #b00020; padding: 8px 12px; margin: 12px 0; }
        .good { border: 2px solid #1b7a1b; padding: 8px 12px; margin: 12px 0; }
        code { background: #eee; padding: 2px 4px; }
    </style>
</head>
<body>
    <h1>SQL-injection</h1>
    <form method="GET">
        <label>Hallgató neve: <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" size="40"></label>
        <button type="submit">Keresés</button>
    </form>
    <p>Próbáld ki: <code>Kiss János</code>, majd <code>' OR '1'='1</code>, végül egy sima <code>'</code> jelet.</p>

    <?php if ($name !== ''): ?>
    <div class="bad">
        <h2>Összefűzött SQL (rossz)</h2>
        <p>A lekérdezés: <code><?= htmlspecialchars($unsafeSql) ?></code></p>
        <?php if ($unsafeError !== ''): ?>
            <p>SQL hiba: <?= htmlspecialchars($unsafeError) ?></p>
        <?php else: ?>
            <p>Találatok: <?= count($unsafeRows) ?></p>
            <ul><?php foreach ($unsafeRows as $r): ?><li><?= htmlspecialchars($r['name']) ?> (<?= htmlspecialchars($r['major']) ?>)</li><?php endforeach; ?></ul>
        <?php endif; ?>
    </div>

    <div class="good">
        <h2>Prepared statement (jó)</h2>
        <p>Találatok: <?= count($safeRows) ?></p>
        <ul><?php foreach ($safeRows as $r): ?><li><?= htmlspecialchars($r['name']) ?> (<?= htmlspecialchars($r['major']) ?>)</li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>
</body>
</html>
