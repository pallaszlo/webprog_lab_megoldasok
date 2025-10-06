<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.2 Feladat - Employee osztály</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>1.2 Feladat - Absztrakt Employee osztály</h1>

<?php

use csop2\feladat2\Employee;

require_once 'Employee.php';
require_once 'Manager.php';
require_once 'Developer.php';
require_once 'Designer.php';

// Munkavállalók tömbje
$employees = [
    new Manager("Nagy Péter", 500000, 100000),
    new Developer("Kiss Anna", 400000, 5),
    new Designer("Szabó Géza", 350000),
    new Developer("Tóth Judit", 450000, 3)
];

// Szűrés: fizetés > 450000
$highEarners = array_filter($employees, function(Employee $emp): bool {
    return $emp->calculateSalary() > 450000;
});

echo "<h2>Munkavállalók akiknek a fizetése > 450000 Ft:</h2>";
echo "<table>";
echo "<tr><th>Név</th><th>Pozíció</th><th>Fizetés</th></tr>";
foreach ($highEarners as $emp) {
    $position = match(get_class($emp)) {
        'Manager' => 'Manager',
        'Developer' => 'Developer',
        'Designer' => 'Designer',
        default => 'Unknown'
    };
    echo "<tr>";
    echo "<td>{$emp->getName()}</td>";
    echo "<td>{$position}</td>";
    echo "<td>" . number_format($emp->calculateSalary(), 0, ',', ' ') . " Ft</td>";
    echo "</tr>";
}
echo "</table>";

// Nevek tömbje array_map-pel
$names = array_map(function(Employee $emp): string {
    return $emp->getName();
}, $employees);

echo "<h2>Összes munkavállaló neve:</h2>";
echo "<ul>";
foreach ($names as $name) {
    echo "<li>$name</li>";
}
echo "</ul>";

// Összes munkavállaló táblázatban
echo "<h2>Összes munkavállaló:</h2>";
echo "<table>";
echo "<tr><th>Név</th><th>Pozíció</th><th>Számított fizetés</th></tr>";
foreach ($employees as $emp) {
    $position = match(get_class($emp)) {
        'Manager' => 'Manager',
        'Developer' => 'Developer',
        'Designer' => 'Designer',
        default => 'Unknown'
    };
    echo "<tr>";
    echo "<td>{$emp->getName()}</td>";
    echo "<td>{$position}</td>";
    echo "<td>" . number_format($emp->calculateSalary(), 0, ',', ' ') . " Ft</td>";
    echo "</tr>";
}
echo "</table>";

?>

</body>
</html>
