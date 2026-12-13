<?php
// Létrehozza az api_lab adatbázist, a mintaadatokat és a teszt felhasználót.
// Futtatás: böngészőben nyisd meg a setup.php-t. Bármikor újra futtatható (alaphelyzetbe állít).

try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec(file_get_contents(__DIR__ . '/db/schema.sql'));

    $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (:u, :p)');
    $stmt->execute([':u' => 'test', ':p' => password_hash('test', PASSWORD_DEFAULT)]);

    $uzenet = 'Kész: az api_lab adatbázis létrejött. API felhasználó: test / test.';
} catch (PDOException $e) {
    $uzenet = 'Hiba: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>Setup</title></head>
<body>
    <p><?= htmlspecialchars($uzenet) ?></p>
    <p><a href="api/students.php">Az API első kipróbálása: /api/students.php</a></p>
</body>
</html>
