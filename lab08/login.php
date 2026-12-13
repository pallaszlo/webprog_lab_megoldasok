<?php
// Bejelentkezés - MEGOLDÁS
session_start();
require_once 'src/Database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: account.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = Database::getConnection()->prepare(
        'SELECT id, username, password FROM accounts WHERE username = :u'
    );
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);               // új munkamenet-azonosító (session fixation ellen)
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: account.php');
        exit;
    }

    // Egyetlen üzenet: ne derüljön ki, hogy a név vagy a jelszó volt rossz
    $message = 'Hibás felhasználónév vagy jelszó!';
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Bejelentkezés</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 420px; margin: 40px auto; }
        .error { color: #b00020; }
        .ok { color: #1b7a1b; }
        .field { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Bejelentkezés</h1>

    <?php if (isset($_GET['registered'])): ?>
        <p class="ok">Sikeres regisztráció, most már bejelentkezhetsz.</p>
    <?php endif; ?>
    <?php if ($message !== ''): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="field">
            <label>Felhasználónév:<br><input type="text" name="username" required></label>
        </div>
        <div class="field">
            <label>Jelszó:<br><input type="password" name="password" required></label>
        </div>
        <button type="submit">Bejelentkezés</button>
    </form>
    <p><a href="register.php">Regisztráció</a></p>
    <p><small>Teszt: test / test, anna / anna123, bela / bela123</small></p>
</body>
</html>
