<?php
// Felhasználói preferenciák sütivel

// Alapértelmezett értékek
$defaults = [
    'bg_color' => '#ffffff',
    'text_color' => '#000000',
    'font_size' => '16px'
];

// Preferenciák betöltése sütikből
$bg_color = $_COOKIE['bg_color'] ?? $defaults['bg_color'];
$text_color = $_COOKIE['text_color'] ?? $defaults['text_color'];
$font_size = $_COOKIE['font_size'] ?? $defaults['font_size'];

// Form feldolgozása
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset'])) {
        // Sütik törlése
        setcookie('bg_color', '', time() - 3600);
        setcookie('text_color', '', time() - 3600);
        setcookie('font_size', '', time() - 3600);
        header('Location: index.php');
        exit;
    } else {
        // Preferenciák mentése
        $bg_color = $_POST['bg_color'] ?? $defaults['bg_color'];
        $text_color = $_POST['text_color'] ?? $defaults['text_color'];
        $font_size = $_POST['font_size'] ?? $defaults['font_size'];

        setcookie('bg_color', $bg_color, time() + (30 * 24 * 60 * 60));
        setcookie('text_color', $text_color, time() + (30 * 24 * 60 * 60));
        setcookie('font_size', $font_size, time() + (30 * 24 * 60 * 60));

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Felhasználói preferenciák</title>
    <style>
        body {
            background-color: <?php echo $bg_color; ?>;
            color: <?php echo $text_color; ?>;
            font-size: <?php echo $font_size; ?>;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
    </style>
</head>
<body>
    <h1>Felhasználói preferenciák</h1>

    <form method="POST">
        <div>
            <label>Háttérszín:</label><br>
            <select name="bg_color">
                <option value="#ffffff" <?php echo $bg_color === '#ffffff' ? 'selected' : ''; ?>>Fehér</option>
                <option value="#000000" <?php echo $bg_color === '#000000' ? 'selected' : ''; ?>>Fekete</option>
                <option value="#cccccc" <?php echo $bg_color === '#cccccc' ? 'selected' : ''; ?>>Szürke</option>
                <option value="#0066ff" <?php echo $bg_color === '#0066ff' ? 'selected' : ''; ?>>Kék</option>
            </select>
        </div>

        <div style="margin-top: 10px;">
            <label>Szövegszín:</label><br>
            <select name="text_color">
                <option value="#000000" <?php echo $text_color === '#000000' ? 'selected' : ''; ?>>Fekete</option>
                <option value="#ffffff" <?php echo $text_color === '#ffffff' ? 'selected' : ''; ?>>Fehér</option>
                <option value="#ff0000" <?php echo $text_color === '#ff0000' ? 'selected' : ''; ?>>Piros</option>
                <option value="#00aa00" <?php echo $text_color === '#00aa00' ? 'selected' : ''; ?>>Zöld</option>
            </select>
        </div>

        <div style="margin-top: 10px;">
            <label>Betűméret:</label><br>
            <select name="font_size">
                <option value="12px" <?php echo $font_size === '12px' ? 'selected' : ''; ?>>Kicsi (12px)</option>
                <option value="16px" <?php echo $font_size === '16px' ? 'selected' : ''; ?>>Közepes (16px)</option>
                <option value="20px" <?php echo $font_size === '20px' ? 'selected' : ''; ?>>Nagy (20px)</option>
            </select>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" name="save">Beállítások mentése</button>
            <button type="submit" name="reset">Alapértelmezés visszaállítása</button>
        </div>
    </form>

    <p style="margin-top: 30px;">A beállítások 30 napig maradnak érvényes.</p>
</body>
</html>
