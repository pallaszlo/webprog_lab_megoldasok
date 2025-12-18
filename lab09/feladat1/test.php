<?php
/**
 * REST API Teszter - Curl alapú (Részletes kimenet minden kérésnél)
 */

$baseUrl = 'http://university-api.test/students.php';

echo "=== REST API Teszter ===\n\n";

// ============================================
// 1. GET - Összes hallgató
// ============================================
echo "1. GET - Összes hallgató listázása\n";
echo "URL: $baseUrl\n\n";

$ch = curl_init($baseUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

echo "HTTP Státusz: $httpCode\n";
echo "Válasz:\n";
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

$studentId = $data['data']['students'][0]['id'] ?? null;
echo "---\n\n";

// ============================================
// 2. POST - Új hallgató
// ============================================
echo "2. POST - Új hallgató létrehozása\n";
echo "URL: $baseUrl\n\n";

$postData = [
    'name' => 'Test Hallgató',
    'major' => 'Informatika',
    'grade' => 8.5,
    'enrollment_year' => 2023
];

echo "Küldendő adat:\n";
echo json_encode($postData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

$ch = curl_init($baseUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

echo "HTTP Státusz: $httpCode\n";
echo "Válasz:\n";
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

$newId = $data['data']['id'] ?? null;
echo "Új hallgató ID: $newId\n";
echo "---\n\n";

// ============================================
// 3. GET - Egy hallgató (az újonnan létrehozottat)
// ============================================
echo "3. GET - Egy hallgató lekérdezése\n";
$url = $baseUrl . "?id=$newId";
echo "URL: $url\n\n";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

echo "HTTP Státusz: $httpCode\n";
echo "Válasz:\n";
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
echo "---\n\n";

// ============================================
// 4. PUT - Hallgató frissítése
// ============================================
echo "4. PUT - Hallgató frissítése\n";
$url = $baseUrl . "?id=$newId";
echo "URL: $url\n\n";

$putData = [
    'name' => 'Frissített Hallgató',
    'major' => 'Matematika',
    'grade' => 9.0,
    'enrollment_year' => 2023
];

echo "Küldendő adat:\n";
echo json_encode($putData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($putData));
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

echo "HTTP Státusz: $httpCode\n";
echo "Válasz:\n";
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
echo "---\n\n";

// ============================================
// 5. DELETE - Hallgató törlése
// ============================================
echo "5. DELETE - Hallgató törlése\n";
$url = $baseUrl . "?id=$newId";
echo "URL: $url\n\n";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

echo "HTTP Státusz: $httpCode\n";
echo "Válasz:\n";
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
echo "---\n\n";

// ============================================
// 6. GET - Törlés után (404 ellenőrzés)
// ============================================
echo "6. GET - Törlött hallgató lekérdezése (404 elvárt)\n";
$url = $baseUrl . "?id=$newId";
echo "URL: $url\n\n";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

echo "HTTP Státusz: $httpCode\n";
echo "Válasz:\n";
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
echo "---\n\n";

echo "=== Teszt vége ===\n";
