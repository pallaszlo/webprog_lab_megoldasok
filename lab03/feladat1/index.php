<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.1 Feladat - User osztály statikus tagokkal</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        ul { list-style-type: none; padding: 0; }
        li { padding: 8px; margin: 5px 0; background: #f4f4f4; border-left: 4px solid #007bff; }
    </style>
</head>
<body>
    <h1>1.1 Feladat - User osztály statikus tagokkal</h1>

<?php

require_once 'User.php';

// Felhasználók tömbje
$users = [
    new User("Kiss", "János", 1995),
    new User("Nagy", "Anna", 2010),
    new User("Szabó", "Péter", 1988),
    new User("Tóth", "Éva", 2005),
    new User("Kovács", "Zsolt", 1972)
];

// 2000 előtt születettek szűrése
$born2000Before = array_filter($users, function($user) {
    return $user->getBirthYear() < 2000;
});

echo "<h2>2000 előtt születettek:</h2>";
echo "<ul>";
foreach ($born2000Before as $user) {
    echo "<li>{$user->getLastName()} {$user->getFirstName()} - {$user->getAge()} éves</li>";
}
echo "</ul>";

// Nagykorúak szűrése
$adults = array_filter($users, function($user) {
    return $user->getAge() >= User::getMinAge();
});

echo "<h2>Nagykorúak (legalább " . User::getMinAge() . " évesek):</h2>";
echo "<ul>";
foreach ($adults as $user) {
    echo "<li>{$user->getLastName()} {$user->getFirstName()} - {$user->getAge()} éves</li>";
}
echo "</ul>";

?>

</body>
</html>
