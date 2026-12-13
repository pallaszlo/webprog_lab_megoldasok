<?php
// Létrehozza az adatbázist és betölti a mintaadatokat (db/schema.sql).
// Futtatás: böngészőben nyisd meg a setup.php-t. Bármikor újra futtatható (alaphelyzetbe állít).

try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec(file_get_contents(__DIR__ . '/db/schema.sql'));
    $uzenet = 'Kész: a university_lab adatbázis és a minta adatok létrejöttek.';
} catch (PDOException $e) {
    $uzenet = 'Hiba: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>Setup</title></head>
<body>
    <p><?= htmlspecialchars($uzenet) ?></p>
    <p><a href="list.php">Tovább a hallgatók listájához</a></p>
</body>
</html>
