<?php
// MySQLi adatbázis kapcsolat

$host = "localhost";
$username = "root";
$password = "";
$database = "university";

$connection = new mysqli($host, $username, $password, $database);

// Hibakezelés
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// UTF-8 karakterkódolás
$connection->set_charset('utf8mb4');

echo "MySQLi - Sikeres adatbázis kapcsolat!<br>";
echo "Database: " . $database . "<br>";
echo "Charset: utf8mb4<br>";

$connection->close();
?>
