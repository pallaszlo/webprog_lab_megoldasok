<?php
// Adatbázis és táblák létrehozása
$con = mysqli_connect('localhost', 'root', '');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$con->set_charset('utf8mb4');

// Adatbázis létrehozása
$sql = "CREATE DATABASE IF NOT EXISTS banking_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($con->query($sql) === TRUE) {
    echo "Database created successfully.<br>";
} else {
    echo "Error creating database: " . $con->error . "<br>";
}

// Adatbázis kiválasztása
$con->select_db("banking_app");

// Customers tábla
$sql = "CREATE TABLE IF NOT EXISTS customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    balance DECIMAL(10, 2) DEFAULT 0.00
)";

if ($con->query($sql) === TRUE) {
    echo "Table 'customers' created successfully.<br>";
} else {
    echo "Error creating table: " . $con->error . "<br>";
}

// Transactions tábla
$sql = "CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender_id INT,
    receiver_id INT,
    amount DECIMAL(10, 2),
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES customers(id),
    FOREIGN KEY (receiver_id) REFERENCES customers(id)
)";

if ($con->query($sql) === TRUE) {
    echo "Table 'transactions' created successfully.<br>";
} else {
    echo "Error creating table: " . $con->error . "<br>";
}

// Teszt felhasználók beszúrása
$password1 = password_hash('password1', PASSWORD_DEFAULT);
$password2 = password_hash('password2', PASSWORD_DEFAULT);

$sql = "INSERT IGNORE INTO customers (username, password, balance) VALUES (?, ?, ?)";
$stmt = $con->prepare($sql);

// User1
$username1 = 'user1';
$balance1 = 10000.00;
$stmt->bind_param('ssd', $username1, $password1, $balance1);
$stmt->execute();

// User2
$username2 = 'user2';
$balance2 = 5000.00;
$stmt->bind_param('ssd', $username2, $password2, $balance2);
$stmt->execute();

echo "Test users inserted successfully.<br>";
$stmt->close();
$con->close();

echo "Setup completed successfully!";
?>
