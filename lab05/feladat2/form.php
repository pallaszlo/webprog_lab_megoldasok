<?php
// Feladat 2 - Szeparált feldolgozás
// form.php - csak az űrlap
?>
<!DOCTYPE html>
<html>
<head>
    <title>GET és POST feldolgozás</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Űrlap feldolgozása (szeparált)</h2>
    <form method="POST" action="process.php">
        Név: <input type="text" name="nev" value=""><br><br>
        E-mail: <input type="text" name="email" value=""><br><br>
        <input type="submit" value="Elküldés">
    </form>
</body>
</html>
