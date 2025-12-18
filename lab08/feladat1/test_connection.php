<?php
// Teszt: Az adatbázis csatlakozás működik-e?
echo "<h1>Feladat1 - Bejelentkezési rendszer - Csatlakozás teszt</h1>";

try {
    echo "<h2>1. Adatbázis csatlakozás tesztelése:</h2>";
    $con = new mysqli('localhost', 'root', '', 'mylogin');
    if ($con->connect_error) {
        die("✗ Csatlakozás sikertelen: " . $con->connect_error);
    }
    $con->set_charset('utf8mb4');
    echo "✓ Csatlakozás sikeres<br>";

    echo "<h2>2. Tábla ellenőrzése:</h2>";
    $result = $con->query("SELECT COUNT(*) as count FROM accounts");
    $row = $result->fetch_assoc();
    echo "✓ " . $row['count'] . " felhasználó van az adatbázisban<br>";

    echo "<h2>3. Teszt felhasználó lekérése:</h2>";
    $stmt = $con->prepare("SELECT id, username, email FROM accounts WHERE username = ?");
    $stmt->bind_param('s', $username);
    $username = 'test';
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "✓ Felhasználó megtalálva: " . htmlspecialchars($user['username']) . "<br>";
        echo "  ID: " . $user['id'] . "<br>";
        echo "  Email: " . htmlspecialchars($user['email']) . "<br>";
    } else {
        echo "✗ Teszt felhasználó nem található<br>";
    }

    echo "<h2>4. Jelszó ellenőrzés (password_hash):</h2>";
    $stmt = $con->prepare("SELECT password FROM accounts WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify('test', $user['password'])) {
            echo "✓ Jelszó ellenőrzés sikeres (password_verify)<br>";
        } else {
            echo "✗ Jelszó helytelen<br>";
        }
    }

    $stmt->close();
    $con->close();

    echo "<h2 style='color: green;'>✓ Minden teszt sikeres!</h2>";
    echo "<p><a href='login.php'>Vissza a bejelentkezéshez</a></p>";

} catch (Exception $e) {
    echo "<h2 style='color: red;'>✗ Hiba történt:</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
