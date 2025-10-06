<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.4 Feladat - Shape + Drawable</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        .shape-container { margin: 20px 0; }
        .shape {
            display: inline-block;
            padding: 15px 20px;
            margin: 10px;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #6c757d; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>1.4 Feladat - Absztrakt Shape + Drawable interfész</h1>

<?php

require_once 'Drawable.php';
require_once 'Shape.php';
require_once 'Circle.php';
require_once 'Rectangle.php';
require_once 'Triangle.php';

// Alakzatok tömbje
$shapes = [
    new Circle("red", 5),
    new Rectangle("blue", 4, 6),
    new Triangle("green", 3, 4, 5),
    new Circle("yellow", 3),
    new Rectangle("purple", 5, 5)
];

// Szűrés: terület > 30
$largeShapes = array_filter($shapes, function(Shape $shape): bool {
    return $shape->getArea() > 30;
});

echo "<h2>Alakzatok területtel > 30:</h2>";
echo "<table>";
echo "<tr><th>Alakzat</th><th>Szín</th><th>Terület</th><th>Kerület</th></tr>";
foreach ($largeShapes as $shape) {
    $type = match(get_class($shape)) {
        'Circle' => 'Circle',
        'Rectangle' => 'Rectangle',
        'Triangle' => 'Triangle',
        default => 'Unknown'
    };
    echo "<tr>";
    echo "<td>{$type}</td>";
    echo "<td>{$shape->getColor()}</td>";
    echo "<td>" . number_format($shape->getArea(), 2) . "</td>";
    echo "<td>" . number_format($shape->getPerimeter(), 2) . "</td>";
    echo "</tr>";
}
echo "</table>";

// Rendezés terület szerint
usort($shapes, function(Shape $a, Shape $b): int {
    return $a->getArea() <=> $b->getArea();
});

echo "<h2>Összes alakzat (terület szerint rendezve):</h2>";
echo "<div class='shape-container'>";
foreach ($shapes as $shape) {
    echo $shape->draw();
    echo " Terület: " . number_format($shape->getArea(), 2);
    echo ", Kerület: " . number_format($shape->getPerimeter(), 2);
    echo "<br>";
}
echo "</div>";

echo "<h2>Részletes lista:</h2>";
echo "<table>";
echo "<tr><th>Alakzat</th><th>Szín</th><th>Terület</th><th>Kerület</th></tr>";
foreach ($shapes as $shape) {
    $type = match(get_class($shape)) {
        'Circle' => 'Circle',
        'Rectangle' => 'Rectangle',
        'Triangle' => 'Triangle',
        default => 'Unknown'
    };
    echo "<tr>";
    echo "<td>{$type}</td>";
    echo "<td>{$shape->getColor()}</td>";
    echo "<td>" . number_format($shape->getArea(), 2) . "</td>";
    echo "<td>" . number_format($shape->getPerimeter(), 2) . "</td>";
    echo "</tr>";
}
echo "</table>";

?>

</body>
</html>
