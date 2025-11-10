<?php
// Feladat 5: Jelölőnégyzetek feldolgozása
?>
<!DOCTYPE html>
<html>
<head>
    <title>Épületek hozzáférése</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Épület hozzáférés és kerekesszék igény</h2>

    <?php
    if (isset($_POST['formSubmit'])) {
        echo "<h3>Kijelölt épületek:</h3>";

        if (isset($_POST['formDoor']) && count($_POST['formDoor']) > 0) {
            echo "<ul>";
            foreach ($_POST['formDoor'] as $door) {
                $door = htmlspecialchars($door, ENT_QUOTES, 'UTF-8');
                $labels = [
                    'A' => 'Acorn Building',
                    'B' => 'Brown Hall',
                    'C' => 'Carnegie Complex',
                    'D' => 'Drake Commons',
                    'E' => 'Elliot House'
                ];
                echo "<li>" . ($labels[$door] ?? $door) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Nem jelöltél meg épületet.</p>";
        }

        echo "<h3>Kerekesszékes hozzáférés:</h3>";
        if (isset($_POST['formWheelchair'])) {
            echo "<p><strong>Igen, kerekesszékes hozzáférés szükséges.</strong></p>";
        } else {
            echo "<p>Nem szükséges kerekesszékes hozzáférés.</p>";
        }
        echo "<hr>";
    }
    ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <p>Which buildings do you want access to?<br>
            <input type="checkbox" name="formDoor[]" value="A"> Acorn Building<br>
            <input type="checkbox" name="formDoor[]" value="B"> Brown Hall<br>
            <input type="checkbox" name="formDoor[]" value="C"> Carnegie Complex<br>
            <input type="checkbox" name="formDoor[]" value="D"> Drake Commons<br>
            <input type="checkbox" name="formDoor[]" value="E"> Elliot House
        </p>
        <p>Do you need wheelchair access?
            <input type="checkbox" name="formWheelchair" value="Yes">
        </p>
        <input type="submit" name="formSubmit" value="Submit">
    </form>
</body>
</html>
