<?php
// "Emlékezz rám" bejelentkezés - MEGOLDÁS (csak sütik)

$users = [
    'admin' => 'admin123',
    'user1' => 'pass123',
    'janos' => 'jelszo',
];

$message = '';

// 1. Űrlap feldolgozása
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['login'])) {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (isset($users[$username]) && $users[$username] === $password) {
            // "Emlékezz rám": 30 nap; különben 0 = a böngésző bezárásáig él
            $expires = isset($_POST['remember']) ? time() + 30 * 24 * 60 * 60 : 0;
            setcookie('user', $username, $expires, '/');

            header('Location: index.php');
            exit;
        }

        $message = 'Hibás felhasználónév vagy jelszó!';

    } elseif (isset($_POST['logout'])) {
        setcookie('user', '', time() - 3600, '/');

        header('Location: index.php');
        exit;
    }
}

// 2. Ki van bejelentkezve? (automatikus bejelentkezés a sütiből)
$user = null;
if (isset($_COOKIE['user']) && isset($users[$_COOKIE['user']])) {
    $user = $_COOKIE['user'];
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
        .field { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Bejelentkezés</h1>

    <?php if ($message !== ''): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($user === null): ?>
        <form method="POST">
            <div class="field">
                <label>Felhasználónév:<br>
                <input type="text" name="username" required></label>
            </div>
            <div class="field">
                <label>Jelszó:<br>
                <input type="password" name="password" required></label>
            </div>
            <div class="field">
                <label><input type="checkbox" name="remember"> Emlékezz rám</label>
            </div>
            <button type="submit" name="login">Bejelentkezés</button>
        </form>
        <p><small>Teszt: admin/admin123, user1/pass123, janos/jelszo</small></p>
    <?php else: ?>
        <h2>Üdvözlünk, <?= htmlspecialchars($user) ?>!</h2>
        <form method="POST">
            <button type="submit" name="logout">Kijelentkezés</button>
        </form>
    <?php endif; ?>
</body>
</html>
