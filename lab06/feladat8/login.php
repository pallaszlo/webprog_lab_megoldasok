<?php
session_start();

$users = [
    'admin' => 'admin123',
    'user1' => 'pass123'
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['user'] = $username;
        $_SESSION['last_activity'] = time();
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Hibás felhasználónév vagy jelszó!';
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

    <?php if ($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['timeout'])): ?>
        <p style="color: red;">A munkamenet lejárt 5 perc inaktivitás után!</p>
    <?php endif; ?>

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
            <button type="submit">Bejelentkezés</button>
        </div>
    </form>

    <p style="margin-top: 20px; font-size: 12px;">
        Tesztfelhasználók: admin/admin123, user1/pass123
    </p>
</body>
</html>
