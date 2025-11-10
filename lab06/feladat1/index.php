<?php
// Látogatásszámláló sütivel

if (!isset($_COOKIE['visit_count'])) {
    setcookie('visit_count', 1, time() + (30 * 24 * 60 * 60));
    $message = "Üdvözlünk először!";
} else {
    $_COOKIE['visit_count']++;
    setcookie('visit_count', $_COOKIE['visit_count'], time() + (30 * 24 * 60 * 60));
    $message = "Ez a(z) " . $_COOKIE['visit_count'] . ". látogatásod!";
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Látogatásszámláló</title>
</head>
<body>
    <h1>Látogatásszámláló</h1>
    <p><?php echo $message; ?></p>
    <p>Frissítsd az oldalt a számlálóhoz!</p>
</body>
</html>
