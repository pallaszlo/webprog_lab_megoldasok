<?php
// Létrehozza az adatbázist és három teszt felhasználót (a jelszavakat itt hash-eljük).
// Futtatás: böngészőben nyisd meg a setup.php-t. Bármikor újra futtatható (alaphelyzetbe állít).

try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec(file_get_contents(__DIR__ . '/db/schema.sql'));

    $stmt = $pdo->prepare(
        'INSERT INTO accounts (username, password, email, balance) VALUES (:u, :p, :e, :b)'
    );
    $users = [
        ['test', 'test',     'test@example.com', 5000],
        ['anna', 'anna123',  'anna@example.com',  2500],
        ['bela', 'bela123',  'bela@example.com',  1000],
    ];
    foreach ($users as [$username, $password, $email, $balance]) {
        $stmt->execute([
            ':u' => $username,
            ':p' => password_hash($password, PASSWORD_DEFAULT),
            ':e' => $email,
            ':b' => $balance,
        ]);
    }
    $uzenet = 'Kész. Teszt felhasználók (felhasználónév / jelszó): test / test, anna / anna123, bela / bela123.';
} catch (PDOException $e) {
    $uzenet = 'Hiba: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>Setup</title></head>
<body>
    <p><?= htmlspecialchars($uzenet) ?></p>
    <p><a href="login.php">Tovább a bejelentkezéshez</a></p>
</body>
</html>
