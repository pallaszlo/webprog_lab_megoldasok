<?php
// Adatbázis és táblák létrehozása
$con = mysqli_connect('localhost', 'root', '');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$con->set_charset('utf8mb4');

// Adatbázis létrehozása
$sql = "CREATE DATABASE IF NOT EXISTS mylogin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($con->query($sql) === TRUE) {
    echo "Database created successfully.<br>";
} else {
    echo "Error creating database: " . $con->error . "<br>";
}

// Adatbázis kiválasztása
$con->select_db("mylogin");

// Accounts tábla létrehozása
$sql = "CREATE TABLE IF NOT EXISTS accounts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL
)";

if ($con->query($sql) === TRUE) {
    echo "Table 'accounts' created successfully.<br>";
} else {
    echo "Error creating table: " . $con->error . "<br>";
}

// Teszt felhasználó beszúrása (jelszó: test)
$password = password_hash('test', PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO accounts (username, password, email) VALUES ('test', ?, 'test@test.com')";
$stmt = $con->prepare($sql);
$stmt->bind_param('s', $password);
if ($stmt->execute()) {
    echo "Test user inserted successfully.<br>";
} else {
    echo "Error inserting test user: " . $con->error . "<br>";
}

$stmt->close();
$con->close();

echo "Setup completed successfully!";
?>
