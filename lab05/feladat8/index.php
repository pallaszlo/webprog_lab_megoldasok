<?php
// Feladat 8: Fájlfeltöltés validálása

$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    if (!isset($_FILES['uploaded_file'])) {
        $errors[] = "Hiba: Fájl nem lett kiválasztva!";
    } else {

        //print_r($_FILES);
        $file = $_FILES['uploaded_file'];
        $filename = basename($file['name']);
        $file_size = $file['size'];
        $file_tmp = $file['tmp_name'];
        $file_error = $file['error'];

        // Fájl kiválasztás-e
        if ($file_error !== UPLOAD_ERR_OK) {
            $errors[] = "Hiba a feltöltéskor!";
        } else {
            // Fájlnév kiterjesztésének ellenőrzése
            $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $allowed_ext = ['pdf', 'txt'];

            if (!in_array($file_ext, $allowed_ext)) {
                $errors[] = "Hiba: Csak PDF és TXT fájlok engedélyezve!";
            }

            // Fájlméret ellenőrzése (max 3MB = 3145728 byte)
            $max_size = 3 * 1024 * 1024;
            if ($file_size > $max_size) {
                $errors[] = "Hiba: A fájl túl nagy! Maximum 3MB engedélyezett.";
            }

            // Ha nincs hiba, feltöltjük
            if (empty($errors)) {
                $new_filename = $upload_dir . time() . "_" . $filename;
                if (move_uploaded_file($file_tmp, $new_filename)) {
                    $success = true;
                } else {
                    $errors[] = "Hiba: A fájl feltöltése nem sikerült!";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fájlfeltöltés</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Fájlfeltöltés (PDF vagy TXT, max 3MB)</h2>

    <?php
    if (!empty($errors)) {
        echo "<div style='color:red; background-color:#ffe0e0; padding:10px; border:1px solid red;'>";
        echo "<h3>Hibák:</h3>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        echo "</div>";
        echo "<hr>";
    }

    if ($success) {
        echo "<div style='color:green; background-color:#e0ffe0; padding:10px; border:1px solid green;'>";
        echo "<h3>Sikeres feltöltés!</h3>";
        echo "<p>A fájl sikeresen feltöltésre került.</p>";
        echo "</div>";
        echo "<hr>";
    }
    ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data">
        <label>Válassz fájlt (PDF vagy TXT, max 3MB):</label><br>
        <input type="file" name="uploaded_file[]" multiple><br><br>
        <input type="submit" value="Feltöltés" name="submit">
    </form>
</body>
</html>
