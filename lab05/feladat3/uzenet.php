<?php
// Feladat 3 d): tárolt (stored) XSS
// Az üzenetet változatlanul tároljuk, és kiíráskor védjük.
session_start();

if (!empty($_POST['uzenet'])) {
    $_SESSION['uzenetek'][] = $_POST['uzenet'];
}
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>XSS: tárolt üzenetek</title></head>
<body>
    <form method="POST">
        <input name="uzenet"> <button>Küld</button>
    </form>

    <?php foreach ($_SESSION['uzenetek'] ?? [] as $uzenet): ?>
        <p><?= htmlspecialchars($uzenet, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endforeach; ?>
</body>
</html>
