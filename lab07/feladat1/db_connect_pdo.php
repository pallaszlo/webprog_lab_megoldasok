<?php
// PDO adatbázis kapcsolat

$host = "localhost";
$db_name = "university";
$username = "root";
$password = "";

try {
    $dsn = "mysql:host=" . $host . ";dbname=" . $db_name . ";charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);

    // Error mode beállítása
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "PDO - Sikeres adatbázis kapcsolat!<br>";
    echo "Database: " . $db_name . "<br>";
    echo "Charset: utf8mb4<br>";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
