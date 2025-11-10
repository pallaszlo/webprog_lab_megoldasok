<?php
// Feladat 2 - Egy fájlban feldolgozás
// index.php - űrlap és feldolgozás együtt
?>
<!DOCTYPE html>
<html>
<head>
    <title>GET és POST feldolgozás (egy fájlban)</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Űrlap feldolgozása (egy fájlban)</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['nev']) && isset($_POST['email'])) {
            $nev = htmlspecialchars($_POST['nev'], ENT_QUOTES, 'UTF-8');
            $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');

            echo "<h3>Feldolgozás eredménye:</h3>";
            echo "<p><strong>Név:</strong> $nev</p>";
            echo "<p><strong>E-mail:</strong> $email</p>";
            echo "<hr>";
        } else {
            echo "<p style='color:red;'>Hiba: Valamely mező hiányzik!</p>";
        }
    }
    ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        Név: <input type="text" name="nev" value=""><br><br>
        E-mail: <input type="text" name="email" value=""><br><br>
        <input type="submit" value="Elküldés">
    </form>
</body>
</html>
