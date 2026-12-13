<?php
// Feladat 4: Kérdés rádiógombokkal
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quiz - Rádiógomb</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Portugália fővárosának kérdése</h2>

    <?php
    if (isset($_POST['elkuldott']) && $_POST['elkuldott'] == 'true') {
        if (isset($_POST['kerdes1'])) {
            $valasz = htmlspecialchars($_POST['kerdes1'], ENT_QUOTES, 'UTF-8');
            if ($valasz == 'Lisszabon') {
                echo "<p style='color:green; font-weight:bold;'>✓ Helyes! Portugália fővárosa: Lisszabon</p>";
            } else {
                echo "<p style='color:red; font-weight:bold;'>✗ Helytelen! A helyes válasz: Lisszabon</p>";
            }
            echo "<hr>";
        } else {
            echo "<p style='color:red;'>Válassz egy választ!</p>";
            echo "<hr>";
        }
    }
    ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <input type="hidden" name="elkuldott" value="true">
        <p><strong>Mi Portugália fővárosa?</strong><br>
            <input name="kerdes1" type="radio" value="Portó"> Portó<br>
            <input name="kerdes1" type="radio" value="Lisszabon"> Lisszabon<br>
            <input name="kerdes1" type="radio" value="Madrid"> Madrid<br>
        </p>
        <input type="submit" value="Tipp elküldése">
    </form>
</body>
</html>
