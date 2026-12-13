<?php
// PHP kliens: az API hívása PHP-ból, a curl kiterjesztéssel (D rész).
// Egyszerre EGY kérés fut: írd át a $keres értékét (1-9), majd futtasd.
//   1-5: alapműveletek token nélkül (a requireToken() megírása után a 3-5. kérés 401-et ad)
//   6-8: bejelentkezés, majd írás tokennel
//   9:   szorgalmi (PATCH tokennel)
header('Content-Type: text/plain; charset=utf-8');
$api = 'http://localhost/webproglabs/lab09/megoldas/api';

$keres = 1;     // melyik kérés fusson: 1-9
$id    = 0;     // 4., 5., 8., 9. kéréshez: az új hallgató azonosítója (3. vagy 7. kérés válaszából)
$token = '';    // 7-9. kéréshez: a 6. kérés válaszából
$adat  = ['name' => 'Teszt Elek', 'major' => 'Marketing', 'gpa' => 8.5, 'enrollment_year' => 2025];


// 1. GET lista ----------------------------------------------------------------
if ($keres === 1) {
    $ch = curl_init($api . '/students.php?sort=gpa&order=desc');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);    // a választ visszaadja, nem írja ki
    $valasz = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "1. GET lista: $status\n$valasz\n\n";
}


// 2. GET egy hallgató ---------------------------------------------------------
if ($keres === 2) {
    $ch = curl_init($api . '/students.php/1');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $valasz = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "2. GET egy hallgató: $status\n$valasz\n\n";
}


// 3. POST token nélkül --------------------------------------------------------
if ($keres === 3) {

    $ch = curl_init($api . '/students.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);                                          // POST kérés
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);      // a törzs JSON
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($adat));                      // a törzs
    $valasz = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "3. POST token nélkül: $status\n$valasz\n\n";
}


// 4. PUT ----------------------------------------------------------------------
if ($keres === 4) {
    $adat['gpa'] = 9.0;

    $ch = curl_init($api . '/students.php/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');                                // más metódus
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($adat));
    $valasz = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "4. PUT: $status\n$valasz\n\n";
}


// 5. DELETE -------------------------------------------------------------------
if ($keres === 5) {
    $ch = curl_init($api . '/students.php/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    $valasz = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "5. DELETE: $status\n$valasz\n\n";
}


// 6. Bejelentkezés ------------------------------------------------------------
if ($keres === 6) {
    $belepes = ['username' => 'test', 'password' => 'test'];

    $ch = curl_init($api . '/login.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($belepes));
    $valasz = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "6. Bejelentkezés: $status\n$valasz\n\n";
}


// 7. POST tokennel ------------------------------------------------------------
if ($keres === 7) {
    $ch = curl_init($api . '/students.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token,                     // a token az Authorization fejlécben megy
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($adat));
    $valasz = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "7. POST tokennel: $status\n$valasz\n\n";
}


// 8. DELETE tokennel ----------------------------------------------------------
if ($keres === 8) {
    $ch = curl_init($api . '/students.php/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
    $valasz = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "8. DELETE tokennel: $status\n$valasz\n\n";
}


// 9. PATCH tokennel (szorgalmi) -----------------------------------------------
if ($keres === 9) {
    $ch = curl_init($api . '/students.php/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token,
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['gpa' => 9.5]));   // csak a módosítandó mező
    $valasz = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "9. PATCH tokennel: $status\n$valasz\n\n";
}
