<?php
session_start();

// Oldal nézetek számlálása
if (!isset($_SESSION['page_views'])) {
    $_SESSION['page_views'] = 0;
}

$_SESSION['page_views']++;

$session_id = session_id();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Látogatásszámláló - Munkamenet</title>
</head>
<body>
    <h1>Látogatásszámláló - Munkamenet</h1>

    <p><strong>Oldalletöltések száma:</strong> <?php echo $_SESSION['page_views']; ?></p>
    <p><strong>Session ID:</strong> <?php echo $session_id; ?></p>

    <h2>Session adatok:</h2>
    <pre><?php print_r($_SESSION); ?></pre>

    <p><a href="index.php">Oldal frissítése</a></p>
    <p><a href="?reset=1">Session törlése</a></p>

    <?php
    if (isset($_GET['reset'])) {
        session_unset();
        session_destroy();
        echo "<p>Session törlésre került. <a href='index.php'>Új munkamenet indítása</a></p>";
    }
    ?>
</body>
</html>
