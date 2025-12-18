<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;

$client = new Client();

echo "<h2>1. Összes felhasználó lekérése</h2>";
$response = $client->get('https://reqres.in/api/users?page=1');
echo "Status: " . $response->getStatusCode() . "<br>";
$data = json_decode($response->getBody(), true);
foreach ($data['data'] as $user) {
    echo $user['first_name'] . " " . $user['last_name'] . "<br>";
}

echo "<h2>2. Új felhasználó létrehozása</h2>";
$response = $client->post('https://reqres.in/api/users', [
    'json' => [
        'name' => 'John Doe',
        'job' => 'Developer'
    ]
]);
echo "Status: " . $response->getStatusCode() . "<br>";
echo "<pre>" . $response->getBody() . "</pre>";

echo "<h2>3. Felhasználó módosítása</h2>";
$response = $client->put('https://reqres.in/api/users/2', [
    'json' => [
        'name' => 'Jane Smith',
        'job' => 'Manager'
    ]
]);
echo "Status: " . $response->getStatusCode() . "<br>";
echo "<pre>" . $response->getBody() . "</pre>";

echo "<h2>4. Felhasználó törlése</h2>";
$response = $client->delete('https://reqres.in/api/users/2');
echo "Status: " . $response->getStatusCode() . "<br>";

echo "<h2>5. HTTP status kódok összefoglalása</h2>";
echo "GET: 200 OK<br>";
echo "POST: 201 Created<br>";
echo "PUT: 200 OK<br>";
echo "DELETE: 204 No Content<br>";
?>
