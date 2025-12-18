<?php
require_once 'Customer.php';

echo "<h1>Feladat2 - Debug</h1>";

try {
    $customer = new Customer();

    echo "<h2>1. Felhasználó keresése (user1):</h2>";
    $user = $customer->getByUsername('user1');

    if ($user) {
        echo "✓ Felhasználó megtalálva<br>";
        echo "Username: " . htmlspecialchars($user['username']) . "<br>";
        echo "ID: " . $user['id'] . "<br>";
        echo "Balance: $" . number_format($user['balance'], 2) . "<br>";
        echo "Hash: " . substr($user['password'], 0, 20) . "...<br>";

        echo "<h2>2. Jelszó ellenőrzés:</h2>";
        $plainPassword = 'password1';
        $result = password_verify($plainPassword, $user['password']);

        if ($result) {
            echo "✓ Jelszó HELYES<br>";
        } else {
            echo "✗ Jelszó HELYTELEN<br>";
            echo "Beküldjük: " . htmlspecialchars($plainPassword) . "<br>";
        }
    } else {
        echo "✗ Felhasználó NEM TALÁLHATÓ<br>";

        echo "<h2>3. Adatbázis tartalmának ellenőrzése:</h2>";
        $conn = new mysqli('localhost', 'root', '', 'banking_app');
        $result = $conn->query("SELECT username, password FROM customers");

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "User: " . htmlspecialchars($row['username']) . " | Hash: " . substr($row['password'], 0, 20) . "...<br>";
            }
        } else {
            echo "Nincs felhasználó az adatbázisban!<br>";
        }
        $conn->close();
    }

} catch (Exception $e) {
    echo "<h2 style='color: red;'>Hiba:</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
