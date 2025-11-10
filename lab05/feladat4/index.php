<?php
// Feladat 4: Számológép
?>
<!DOCTYPE html>
<html>
<head>
    <title>Számológép</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Számológép</h2>

    <?php
    if (isset($_POST['elkuld'])) {
        if (isset($_POST['szam1']) && isset($_POST['szam2']) && isset($_POST['muv'])) {
            $szam1 = floatval($_POST['szam1']);
            $szam2 = floatval($_POST['szam2']);
            $muv = htmlspecialchars($_POST['muv'], ENT_QUOTES, 'UTF-8');

            $eredmeny = null;
            $hiba = false;

            switch ($muv) {
                case '+':
                    $eredmeny = $szam1 + $szam2;
                    break;
                case '-':
                    $eredmeny = $szam1 - $szam2;
                    break;
                case '*':
                    $eredmeny = $szam1 * $szam2;
                    break;
                case '/':
                    if ($szam2 == 0) {
                        echo "<p style='color:red;'><strong>Hiba:</strong> Nullával nem lehet osztani!</p>";
                        $hiba = true;
                    } else {
                        $eredmeny = $szam1 / $szam2;
                    }
                    break;
            }

            if (!$hiba && $eredmeny !== null) {
                echo "<p><strong>Eredmény:</strong> $szam1 $muv $szam2 = $eredmeny</p>";
            }
            echo "<hr>";
        } else {
            echo "<p style='color:red;'>Hiba: Töltsd ki az összes mezőt!</p>";
            echo "<hr>";
        }
    }
    ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        Az első szám: <input type="number" name="szam1" step="any"><br>
        A második szám: <input type="number" name="szam2" step="any"><br>
        Műveleti jel:
        <select name="muv">
            <option>+</option>
            <option>-</option>
            <option>*</option>
            <option>/</option>
        </select><br>
        <input type="submit" name="elkuld" value="Számol">
    </form>
</body>
</html>
