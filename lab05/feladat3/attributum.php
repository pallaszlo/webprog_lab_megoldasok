<?php
// Feladat 3 b): az attribútum idézőjelének lezárása
// Az attribútumba írt értéket is védeni kell.
$nev = $_POST['nev'] ?? '';
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>XSS: attribútum</title></head>
<body>
    <form method="POST">
        <input name="nev" value="<?= htmlspecialchars($nev, ENT_QUOTES, 'UTF-8') ?>">
        <button>Küld</button>
    </form>
</body>
</html>
