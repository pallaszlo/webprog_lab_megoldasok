<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.5 Feladat - Calculator + Magic Methods</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        .result { background: #e7f3ff; padding: 10px; margin: 10px 0; border-left: 4px solid #2196F3; }
        .test-section { margin: 20px 0; padding: 15px; background: #f9f9f9; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>1.5 Feladat - Calculator hierarchy + magic methods</h1>

<?php

require_once 'Calculator.php';
require_once 'AdvCalculator.php';

// Calculators tömb
$calculators = [
    new Calculator(10, 5),
    new Calculator(20, 4),
    new AdvCalculator(8, 2),
    new AdvCalculator(25, 5),
    new Calculator(100, 10)
];

echo "<h2>Összes calculator:</h2>";
foreach ($calculators as $calc) {
    echo "<div class='result'>";
    echo "<strong>" . $calc . "</strong><br>";
    echo "Összeadás: " . $calc->add() . "<br>";
    echo "</div>";
}

// Array_map - összeadás eredmények
$addResults = array_map(function(Calculator $calc): float {
    return $calc->add();
}, $calculators);

echo "<h2>Összeadás eredmények (array_map):</h2>";
echo "<div class='result'>";
echo implode(", ", $addResults);
echo "</div>";

// __toString tesztelés
echo "<h2>__toString() tesztelés:</h2>";
foreach ($calculators as $calc) {
    echo "<div class='result'>$calc</div>";
}

// Magic getterek és setterek tesztelése
echo "<h2>Magic getterek és setterek tesztelése:</h2>";
echo "<div class='test-section'>";
$testCalc = new Calculator(15, 3);
echo "<p>Eredeti értékek: val1 = {$testCalc->val1}, val2 = {$testCalc->val2}</p>";

$testCalc->val1 = 30;
$testCalc->val2 = 6;
echo "<p>Módosított értékek: val1 = {$testCalc->val1}, val2 = {$testCalc->val2}</p>";
echo "<p>Új összeadás: " . $testCalc->add() . "</p>";
echo "</div>";

// AdvCalculator speciális műveletek
echo "<h2>AdvCalculator speciális műveletek:</h2>";
foreach ($calculators as $calc) {
    if ($calc instanceof AdvCalculator) {
        echo "<div class='test-section'>";
        echo "<strong>$calc</strong><br>";
        echo "Hatványozás (val1^2): " . $calc->power(2) . "<br>";
        echo "Négyzetgyök (val1): " . number_format($calc->sqrt(), 2) . "<br>";
        echo "</div>";
    }
}

// Exception tesztelés
echo "<h2>Exception kezelés tesztelése:</h2>";
echo "<div class='test-section'>";
try {
    $errorCalc = new Calculator(10, 0);
    $result = $errorCalc->divide();
} catch (Exception $e) {
    echo "<p style='color: red;'>Elkapott hiba: " . $e->getMessage() . "</p>";
}

try {
    $errorCalc2 = new AdvCalculator(-25, 5);
    $result = $errorCalc2->sqrt();
} catch (Exception $e) {
    echo "<p style='color: red;'>Elkapott hiba: " . $e->getMessage() . "</p>";
}
echo "</div>";

?>

</body>
</html>
