<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.3 Feladat - Comparable interfész</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #28a745; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>1.3 Feladat - Comparable interfész + rendezés</h1>

<?php

use csop2\feladat2\Employee;

require_once 'Comparable.php';
require_once 'Employee.php';
require_once 'Manager.php';
require_once 'Developer.php';
require_once 'Designer.php';

function sortEmployees(array $employees): array {
    usort($employees, function(Employee $a, Employee $b): int {
        return $a->compareTo($b);
    });
    return $employees;
}

// Munkavállalók tömbje
$employees = [
    new Manager("Nagy Péter", 500000, 100000),
    new Developer("Kiss Anna", 400000, 5),
    new Designer("Szabó Géza", 350000),
    new Developer("Tóth Judit", 450000, 3)
];

echo "<h2>Rendezés előtt:</h2>";
echo "<table>";
echo "<tr><th>Név</th><th>Pozíció</th><th>Fizetés</th></tr>";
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

// Rendezés
$employees = sortEmployees($employees);

echo "<h2>Rendezés után (fizetés szerint növekvő):</h2>";
echo "<table>";
echo "<tr><th>Név</th><th>Pozíció</th><th>Fizetés</th></tr>";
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
