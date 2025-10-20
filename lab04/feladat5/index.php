<?php

require_once 'autoload.php';

use Geometry\Circle;
use Geometry\Rectangle;
use Geometry\Calculator as GeomCalc;

echo "<h2>Névterek - Geometry Namespace</h2>";

echo "<h3>Objektumok létrehozása:</h3>";

$circle = new Circle(5);
echo "<p>Circle: {$circle}</p>";

$rect1 = new Rectangle(4, 6);
echo "<p>Rectangle: {$rect1}</p>";

$rect2 = new Rectangle(3, 8);
echo "<p>Rectangle: {$rect2}</p>";

echo "<hr>";
echo "<h3>Egyedi terület és kerület:</h3>";

echo "<p><strong>Kör (r=5):</strong></p>";
echo "<ul>";
echo "<li>Terület: " . number_format($circle->getArea(), 2) . "</li>";
echo "<li>Kerület: " . number_format($circle->getPerimeter(), 2) . "</li>";
echo "</ul>";

echo "<p><strong>Téglalap (4x6):</strong></p>";
echo "<ul>";
echo "<li>Terület: " . number_format($rect1->getArea(), 2) . "</li>";
echo "<li>Kerület: " . number_format($rect1->getPerimeter(), 2) . "</li>";
echo "</ul>";

echo "<hr>";
echo "<h3>Statikus Calculator metódusok:</h3>";

$shapes = [$circle, $rect1, $rect2];

echo "<p><strong>Összes alakzat:</strong></p>";
echo "<ul>";
foreach ($shapes as $shape) {
    echo "<li>{$shape}</li>";
}
echo "</ul>";

echo "<p><strong>Össz terület:</strong> " . number_format(GeomCalc::totalArea($shapes), 2) . "</p>";
echo "<p><strong>Össz kerület:</strong> " . number_format(GeomCalc::totalPerimeter($shapes), 2) . "</p>";
