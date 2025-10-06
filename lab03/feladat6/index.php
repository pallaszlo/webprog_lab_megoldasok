<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.6 Feladat - BankAccount</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #17a2b8; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .error { color: red; padding: 10px; background: #ffe6e6; margin: 10px 0; border-left: 4px solid red; }
        .success { color: green; padding: 10px; background: #e6ffe6; margin: 10px 0; border-left: 4px solid green; }
        .info { background: #e7f3ff; padding: 10px; margin: 10px 0; border-left: 4px solid #2196F3; }
    </style>
</head>
<body>
    <h1>1.6 Feladat - BankAccount + exception handling</h1>

<?php

require_once 'Transaction.php';
require_once 'BankAccount.php';
require_once 'SavingsAccount.php';

// Számlák létrehozása
$accounts = [
    new BankAccount("1001", "Kiss János", 150000),
    new SavingsAccount("2001", "Nagy Anna", 250000, 5),
    new BankAccount("1002", "Szabó Péter", 80000),
    new SavingsAccount("2002", "Tóth Éva", 180000, 3.5),
    new BankAccount("1003", "Kovács Zsolt", 50000)
];

echo "<h2>Tranzakciók tesztelése:</h2>";

// Próbálj negatív összeget befizetni
try {
    $accounts[0]->deposit(-5000);
    echo "<div class='success'>Sikeres befizetés</div>";
} catch (Exception $e) {
    echo "<div class='error'>Hiba: " . $e->getMessage() . "</div>";
}

// Próbálj fedezet nélkül kivenni
try {
    $accounts[4]->withdraw(60000);
    echo "<div class='success'>Sikeres kivét</div>";
} catch (Exception $e) {
    echo "<div class='error'>Hiba: " . $e->getMessage() . "</div>";
}

// Sikeres tranzakciók
try {
    $accounts[0]->deposit(50000);
    echo "<div class='success'>Sikeres befizetés: 50000 Ft</div>";

    $accounts[1]->withdraw(30000);
    echo "<div class='success'>Sikeres kivét: 30000 Ft</div>";
} catch (Exception $e) {
    echo "<div class='error'>Hiba: " . $e->getMessage() . "</div>";
}

// Kamat hozzáadása megtakarítási számlákhoz
echo "<h2>Kamat hozzáadása:</h2>";
foreach ($accounts as $account) {
    if ($account instanceof SavingsAccount) {
        $interest = $account->addInterest();
        echo "<div class='success'>Kamat hozzáadva {$account->getAccountName()} számlájához: " . number_format($interest, 0, ',', ' ') . " Ft</div>";
    }
}

// Szűrés: egyenleg > 100000
$richAccounts = array_filter($accounts, function(BankAccount $account): bool {
    return $account->getBalance() > 100000;
});

echo "<h2>Számlák egyenleggel > 100000 Ft:</h2>";
echo "<table>";
echo "<tr><th>Számlaszám</th><th>Tulajdonos</th><th>Egyenleg</th><th>Típus</th></tr>";
foreach ($richAccounts as $account) {
    $type = match(get_class($account)) {
        'BankAccount' => 'BankAccount',
        'SavingsAccount' => 'SavingsAccount',
        default => 'Unknown'
    };
    echo "<tr>";
    echo "<td>{$account->getAccountNumber()}</td>";
    echo "<td>{$account->getAccountName()}</td>";
    echo "<td>" . number_format($account->getBalance(), 0, ',', ' ') . " Ft</td>";
    echo "<td>{$type}</td>";
    echo "</tr>";
}
echo "</table>";

// Összesített egyenleg
$totalBalance = array_reduce($accounts, function(float $sum, BankAccount $account): float {
    return $sum + $account->getBalance();
}, 0);

echo "<div class='info'>";
echo "<strong>Összes számla összesített egyenlege:</strong> " . number_format($totalBalance, 0, ',', ' ') . " Ft";
echo "</div>";

// Összes számla táblázatban
echo "<h2>Összes számla:</h2>";
echo "<table>";
echo "<tr><th>Számlaszám</th><th>Tulajdonos</th><th>Egyenleg</th><th>Típus</th><th>Extra info</th></tr>";
foreach ($accounts as $account) {
    $type = match(get_class($account)) {
        'BankAccount' => 'BankAccount',
        'SavingsAccount' => 'SavingsAccount',
        default => 'Unknown'
    };
    $extraInfo = "";
    if ($account instanceof SavingsAccount) {
        $extraInfo = "Kamatláb: " . $account->getInterestRate() . "%";
    }
    echo "<tr>";
    echo "<td>{$account->getAccountNumber()}</td>";
    echo "<td>{$account->getAccountName()}</td>";
    echo "<td>" . number_format($account->getBalance(), 0, ',', ' ') . " Ft</td>";
    echo "<td>{$type}</td>";
    echo "<td>{$extraInfo}</td>";
    echo "</tr>";
}
echo "</table>";

?>

</body>
</html>
