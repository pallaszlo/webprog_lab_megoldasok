<?php

require_once 'Student.php';

echo "<h2>Student - Referencia vs Klónozás</h2>";

// Eredeti студент
$student1 = new Student(1, "Kiss", "János");
$student1->addGrade(85);
$student1->addGrade(90);
$student1->addGrade(78);

echo "<p><strong>Eredeti студент:</strong> {$student1}</p>";
echo "<p>Jegyek: " . implode(", ", $student1->getGrades()) . "</p>";
echo "<p>Átlag: " . number_format($student1->getAverage(), 2) . "</p>";

echo "<hr>";
echo "<h3>REFERENCIA hozzárendelés</h3>";

// Referencia hozzárendelés
$student2 = &$student1;
$student2->addGrade(95);

echo "<p><strong>student1 (eredeti):</strong> {$student1}</p>";
echo "<p>Jegyek: " . implode(", ", $student1->getGrades()) . "</p>";
echo "<p>Átlag: " . number_format($student1->getAverage(), 2) . "</p>";

echo "<p><strong>student2 (referencia):</strong> {$student2}</p>";
echo "<p>Jegyek: " . implode(", ", $student2->getGrades()) . "</p>";

echo "<p style='color: blue;'><strong>Eredmény:</strong> Az új jegy mindkét változóban szerepel!</p>";

echo "<hr>";
echo "<h3>KLÓNOZÁS</h3>";

// Új студент klónozáshoz
$student3 = new Student(3, "Nagy", "Anna");
$student3->addGrade(92);
$student3->addGrade(88);
$student3->addGrade(95);

echo "<p><strong>Eredeti (student3):</strong> {$student3}</p>";
echo "<p>Jegyek: " . implode(", ", $student3->getGrades()) . "</p>";

// Klónozás
$student4 = clone $student3;
$student4->addGrade(100);

echo "<p><strong>student3 (eredeti) klónozás után:</strong> {$student3}</p>";
echo "<p>Jegyek: " . implode(", ", $student3->getGrades()) . "</p>";
echo "<p>Átlag: " . number_format($student3->getAverage(), 2) . "</p>";

echo "<p><strong>student4 (klón):</strong> {$student4}</p>";
echo "<p>Jegyek: " . implode(", ", $student4->getGrades()) . "</p>";
echo "<p>Átlag: " . number_format($student4->getAverage(), 2) . "</p>";

echo "<p style='color: green;'><strong>Eredmény:</strong> A klón független másolat! Az új jegy csak a klónban szerepel.</p>";
