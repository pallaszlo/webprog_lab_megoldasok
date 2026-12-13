<?php
// Feladat 3 a) és c): beszúrt HTML és script, hamis bejelentkező űrlap
// A kimenetet htmlspecialchars() védi, ezért a beírt kód csak szövegként jelenik meg.
$nev = $_POST['nev'] ?? '';
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>XSS: név kiírása</title></head>
<body>
    <form method="POST">
        <input name="nev"> <button>Küld</button>
    </form>

    <p>Szia, <?= htmlspecialchars($nev, ENT_QUOTES, 'UTF-8') ?>!</p>
</body>
</html>
