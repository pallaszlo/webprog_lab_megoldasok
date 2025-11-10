<?php
session_start();

// Védelem: csak bejelentkezve lehet hozzáférni
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>

    <p><strong>Üdvözlünk, <?php echo htmlspecialchars($username); echo session_id() ?>!</strong></p>


    <p>Ez a lap csak bejelentkezett felhasználók számára érhető el.</p>

    <form method="POST" action="logout.php">
        <button type="submit">Kijelentkezés</button>
    </form>
</body>
</html>
