<?php
// Emlékezz rám bejelentkezés

$users = [
    'admin' => 'admin123',
    'user1' => 'pass123',
    'janos' => 'jelszo'
];

$message = '';
$logged_in = false;
$username = '';

// Automatikus bejelentkezés ellenőrzése
if (isset($_COOKIE['remember_user'])) {
    $username = $_COOKIE['remember_user'];
    $logged_in = true;
}

// Form feldolgozása
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $username_input = $_POST['username'] ?? '';
        $password_input = $_POST['password'] ?? '';

        if (isset($users[$username_input]) && $users[$username_input] === $password_input) {
            $username = $username_input;
            $logged_in = true;

            // Emlékezz rám checkbox
            if (isset($_POST['remember'])) {
                setcookie('remember_user', $username, time() + (30 * 24 * 60 * 60));
            }
            $message = "Sikeres bejelentkezés!";
        } else {
            $message = "Hibás felhasználónév vagy jelszó!";
        }
    } elseif (isset($_POST['logout'])) {
        $logged_in = false;
        $username = '';
        setcookie('remember_user', '', time() - 3600);
        $message = "Kijelentkezve.";
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Bejelentkezés</title>
</head>
<body>
    <h1>Bejelentkezés</h1>

    <?php if ($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <?php if (!$logged_in): ?>
        <form method="POST">
            <div>
                <label>Felhasználónév:</label><br>
                <input type="text" name="username" required>
            </div>

            <div style="margin-top: 10px;">
                <label>Jelszó:</label><br>
                <input type="password" name="password" required>
            </div>

            <div style="margin-top: 10px;">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Emlékezz rám</label>
            </div>

            <div style="margin-top: 10px;">
                <button type="submit" name="login">Bejelentkezés</button>
            </div>
        </form>

        <p style="margin-top: 20px; font-size: 12px;">
            Tesztfelhasználók: admin/admin123, user1/pass123, janos/jelszo
        </p>
    <?php else: ?>
        <h2>Üdvözlünk, <?php echo $username; ?>!</h2>
        <form method="POST">
            <button type="submit" name="logout">Kijelentkezés</button>
        </form>
    <?php endif; ?>
</body>
</html>
