<?php
// Feladat 1: Globális változók kiírása

echo "<h2>1. \$GLOBALS tömb tartalmaz</h2>";
echo "<pre>";
print_r($GLOBALS);
echo "</pre>";

echo "<h2>2. \$_SERVER tömb (táblázatos forma)</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>Kulcs</th><th>Érték</th></tr>";
foreach ($_SERVER as $key => $value) {
    if (is_array($value)) {
        $value = json_encode($value);
    }
    echo "<tr>";
    echo "<td><strong>" . htmlspecialchars($key) . "</strong></td>";
    echo "<td>" . htmlspecialchars($value) . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
