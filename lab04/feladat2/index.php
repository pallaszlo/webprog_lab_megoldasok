<?php

require_once 'SmartCalculator.php';

echo "<h2>SmartCalculator - Láncolható műveletek</h2>";

try {
    $calc = new SmartCalculator(10);
    echo "<p><strong>Kezdeti érték:</strong> {$calc->getValue()}</p>";

    // Láncolható műveletek
    $result = $calc->add(5)        // 15
                  ->multiply(2)   // 30
                  ->square()      // 900
                  ->sqrt()        // 30
                  ->percent(50)   // 15
                  ->getValue();

    echo "<p><strong>Végeredmény:</strong> $result</p>";
    echo "<p><strong>__toString:</strong> {$calc}</p>";

} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Hiba:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Exception kezelés tesztelése</h3>";

try {
    $calc2 = new SmartCalculator(10);
    $calc2->subtract(15)->sqrt(); // -5-ből nem vonható négyzetgyök
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Elkapott hiba:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Magic metódusok tesztelése</h3>";

try {
    $calc3 = new SmartCalculator(5);
    echo "<p>Kezdeti: " . $calc3->getValue() . "</p>";
    $calc3->square()->cube()->sqrt();
    echo "<p>Négyzetezés, köbezés, gyökvonás után: " . $calc3->getValue() . "</p>";
    echo "<p>Abszolút érték: " . $calc3->abs()->getValue() . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Hiba:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Power és Percent műveletek</h3>";

try {
    $calc4 = new SmartCalculator(2);
    echo "<p>2 az 8-adik hatványon: " . $calc4->power(8)->getValue() . "</p>";

    $calc5 = new SmartCalculator(200);
    echo "<p>200-nak az 50%-a: " . $calc5->percent(50)->getValue() . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Hiba:</strong> " . $e->getMessage() . "</p>";
}
