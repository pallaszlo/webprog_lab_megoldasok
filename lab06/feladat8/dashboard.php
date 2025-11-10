<?php
session_start();

// Timeout beállítása: 5 perc (300 másodperc)
$timeout = 300;

// Ellenőrzés
if (isset($_SESSION['user'])) {
    if (isset($_SESSION['last_activity'])) {
        $inactive = time() - $_SESSION['last_activity'];

        if ($inactive > $timeout) {
            session_unset();
            session_destroy();
            header('Location: login.php?timeout=1');
            exit;
        }
    }

    // Aktivitás frissítése
    $_SESSION['last_activity'] = time();
} else {
    // Nem bejelentkezve
    header('Location: login.php');
    exit;
}

$username = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Session Timeout</title>
</head>
<body>
    <h1>Dashboard</h1>

    <p><strong>Üdvözlünk, <?php echo htmlspecialchars($username); ?>!</strong></p>

    <p>Ez a lap csak bejelentkezett felhasználók számára érhető el.</p>

    <p style="font-size: 12px; color: #666;">
        A munkamenet 5 perc inaktivitás után automatikusan lejár.
    </p>

    <p>
        <a href="dashboard.php">Oldal frissítése (aktivitás frissítése)</a>
    </p>

    <form method="POST" action="logout.php">
        <button type="submit">Kijelentkezés</button>
    </form>
</body>
</html>
