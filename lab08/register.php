<?php
// Regisztráció - MEGOLDÁS
require_once 'src/Database.php';

$errors = [];
$username = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Ellenőrzés (kész)
    if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
        $errors[] = 'A felhasználónév 3-20 karakter: betű, szám vagy aláhúzás.';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Érvénytelen e-mail cím.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'A jelszó legalább 6 karakter legyen.';
    }

    if (!$errors) {
        $pdo = Database::getConnection();

        // Foglalt-e a felhasználónév?
        $stmt = $pdo->prepare('SELECT id FROM accounts WHERE username = :u');
        $stmt->execute([':u' => $username]);

        if ($stmt->fetch()) {
            $errors[] = 'Ez a felhasználónév már foglalt.';
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO accounts (username, password, email) VALUES (:u, :p, :e)'
            );
            $stmt->execute([
                ':u' => $username,
                ':p' => password_hash($password, PASSWORD_DEFAULT),
                ':e' => $email,
            ]);

            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Regisztráció</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 420px; margin: 40px auto; }
        .error { color: #b00020; }
        .field { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Regisztráció</h1>

    <?php foreach ($errors as $err): ?>
        <p class="error"><?= htmlspecialchars($err) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <div class="field">
            <label>Felhasználónév:<br><input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required></label>
        </div>
        <div class="field">
            <label>E-mail:<br><input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required></label>
        </div>
        <div class="field">
            <label>Jelszó:<br><input type="password" name="password" required></label>
        </div>
        <button type="submit">Regisztráció</button>
    </form>
    <p><a href="login.php">Már van fiókom</a></p>
</body>
</html>
