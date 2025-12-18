<?php
// Adatbázis és tábla létrehozása

$host = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password);

$conn->set_charset('utf8mb4');

// Hibakezelés
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Adatbázis létrehozása
$sql = "CREATE DATABASE IF NOT EXISTS university";
if ($conn->query($sql)) {
    echo "Adatbázis 'university' sikeresen létrehozva!<br>";
} else {
    echo "Hiba: " . $conn->error . "<br>";
}

// Adatbázis kiválasztása
$conn->select_db("university");

// Tábla létrehozása
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    major VARCHAR(50) NOT NULL,
    grade DECIMAL(4,2) NOT NULL,
    enrollment_year YEAR NOT NULL
)";

if ($conn->query($sql)) {
    echo "Tábla 'students' sikeresen létrehozva!<br>";
} else {
    echo "Hiba: " . $conn->error . "<br>";
}

// Minta adatok beszúrása
$insert = "INSERT INTO students (name, major, grade, enrollment_year) VALUES
    ('Kiss János', 'Computer Science', 8.75, 2022),
    ('Nagy Anna', 'Mathematics', 9.20, 2021),
    ('Szabó Péter', 'Physics', 7.50, 2023),
    ('Tóth Éva', 'Chemistry', 8.30, 2022),
    ('Kovács Zsolt', 'Biology', 7.80, 2020)";

if ($conn->query($insert)) {
    echo "Minta adatok sikeresen beszúrva!<br>";
} else {
    echo "Hiba: " . $conn->error . "<br>";
}

$conn->close();
?>
