<?php
// Feladat 7: Számkitalálós játék

// Gondolt szám generálása (nem session)
$gondolt_szam = rand(1, 10);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Számkitalálós játék</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Számkitalálós játék (1-10 között)</h2>

    <?php
    if (isset($_POST['elkuldott']) && $_POST['elkuldott'] == 'true') {
        if (isset($_POST['talalgatas']) && !empty($_POST['talalgatas'])) {
            $tipp = intval($_POST['talalgatas']);

            if ($tipp < 1 || $tipp > 10) {
                echo "<p style='color:red;'><strong>A számnak 1 és 10 között kell lennie!</strong></p>";
            } elseif ($tipp == $gondolt_szam) {
                echo "<p style='color:green; font-weight:bold;'>✓ Helyes! A gondolt szám: $gondolt_szam</p>";
            } elseif ($tipp < $gondolt_szam) {
                echo "<p style='color:orange;'><strong>A szám nagyobb, mint $tipp!</strong></p>";
            } else {
                echo "<p style='color:orange;'><strong>A szám kisebb, mint $tipp!</strong></p>";
            }
            echo "<hr>";
        } else {
            echo "<p style='color:red;'>Adj meg egy számot!</p>";
            echo "<hr>";
        }
    }
    ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <input type="hidden" name="elkuldott" value="true">
        <p>Melyik számra gondoltam 1 és 10 között?</p>
        <input name="talalgatas" type="text" placeholder="1-10"><br><br>
        <input type="submit" value="Elküld">
    </form>
</body>
</html>
