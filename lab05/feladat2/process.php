<?php
// Feladat 2 - Szeparált feldolgozás
// process.php - feldolgozás

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nev']) && isset($_POST['email'])) {
        $nev = htmlspecialchars($_POST['nev'], ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');

        echo "<h2>Feldolgozás eredménye:</h2>";
        echo "<p><strong>Név:</strong> $nev</p>";
        echo "<p><strong>E-mail:</strong> $email</p>";
        echo "<br><a href='form.php'>Vissza az űrlaphoz</a>";
    } else {
        echo "<p style='color:red;'>Hiba: Valamely mező hiányzik!</p>";
        echo "<a href='form.php'>Vissza az űrlaphoz</a>";
    }
} else {
    echo "<p>Adatok feldolgozásához küldjön meg az űrlapot!</p>";
    echo "<a href='form.php'>Vissza az űrlaphoz</a>";
}
?>
