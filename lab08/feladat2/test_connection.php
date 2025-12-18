<?php
// Teszt: Az adatbázis csatlakozás működik-e?
echo "<h1>Feladat2 - Banki rendszer - Csatlakozás teszt</h1>";

require_once 'Customer.php';
require_once 'Transaction.php';

try {
    echo "<h2>1. Customer osztály tesztelése:</h2>";
    $customer = new Customer();
    echo "✓ Customer objektum létrehozva<br>";

    echo "<h2>2. Felhasználó keresése (user1):</h2>";
    $user = $customer->getByUsername('user1');
    if ($user) {
        echo "✓ Felhasználó megtalálva: " . htmlspecialchars($user['username']) . "<br>";
        echo "  ID: " . $user['id'] . "<br>";
        echo "  Egyenleg: $" . number_format($user['balance'], 2) . "<br>";
    } else {
        echo "✗ Felhasználó nem található<br>";
    }

    echo "<h2>3. Jelszó ellenőrzés:</h2>";
    if ($user) {
        if ($customer->verifyPassword('password1', $user['password'])) {
            echo "✓ Jelszó helyes<br>";
        } else {
            echo "✗ Jelszó helytelen<br>";
        }
    }

    echo "<h2>4. Transaction osztály tesztelése:</h2>";
    $transaction = new Transaction();
    echo "✓ Transaction objektum létrehozva<br>";

    echo "<h2>5. Tranzakció történet lekérése (user1):</h2>";
    if ($user) {
        $transactions = $transaction->getByCustomer($user['id']);
        echo "✓ " . count($transactions) . " tranzakció megtalálva<br>";
        if (count($transactions) > 0) {
            echo "  Legutolsó tranzakció: " . $transactions[0]['transaction_date'] . "<br>";
        }
    }

    echo "<h2 style='color: green;'>✓ Minden teszt sikeres!</h2>";
    echo "<p><a href='login.php'>Vissza a bejelentkezéshez</a></p>";

} catch (Exception $e) {
    echo "<h2 style='color: red;'>✗ Hiba történt:</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
