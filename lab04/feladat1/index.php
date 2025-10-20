<?php

require_once 'PropertyBag.php';

// PropertyBag tesztelése
$bag = new PropertyBag();

// __set tesztelése
$bag->name = "Kiss János";
$bag->age = 25;
$bag->email = "kiss@example.com";
$bag->hobbies = ["programozás", "játék", "olvasás"];

echo "<h2>PropertyBag tesztelés</h2>";
echo "<p><strong>Összes adat:</strong> " . $bag . "</p>";

// __get tesztelése
echo "<p><strong>Név:</strong> " . $bag->name . "</p>";
echo "<p><strong>Kor:</strong> " . $bag->age . "</p>";

// __isset tesztelése
echo "<p><strong>Email létezik?</strong> " . ($bag->email ? "igen" : "nem") . "</p>";
echo "<p><strong>Telefon létezik?</strong> " . (isset($bag->phone) ? "igen" : "nem") . "</p>";

// __unset tesztelése
echo "<p>Email törlése előtt: " . $bag->email . "</p>";
unset($bag->email);
echo "<p>Email törlés után: " . ($bag->email ?? "törölt") . "</p>";

echo "<p><strong>Végső állapot:</strong> " . $bag . "</p>";
