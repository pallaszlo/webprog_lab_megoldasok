<?php
// Segédfüggvények az API-hoz - MEGOLDÁS

const MAJORS = [
    'Gazdasági informatika',
    'Könyvelés és gazdálkodási informatika',
    'Agrárközgazdaság',
    'Marketing',
    'Általános közgazdaság',
];

/** JSON-választ küld a megadott státuszkóddal, majd leállítja a futást. */
function sendJson(mixed $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Hibaválasz: {"error": "...", "details": [...]} */
function sendError(int $status, string $message, array $details = []): never
{
    $body = ['error' => $message];
    if ($details) {
        $body['details'] = $details;
    }
    sendJson($body, $status);
}

/**
 * A kérés törzsét (JSON) asszociatív tömbként adja vissza.
 * Hibás JSON-szintaxis: 400. Érvényes JSON, de nem objektum (pl. 42, null): 422.
 */
function getJsonInput(): array
{
    try {
        $data = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        sendError(400, 'Érvénytelen JSON a kérés törzsében');
    }
    if (!is_array($data) || array_is_list($data)) {
        sendError(422, 'A kérés törzse JSON-objektum legyen');
    }
    return $data;
}

/** 401-es válasz a hitelesítési felszólítással (WWW-Authenticate, RFC 6750). */
function unauthorized(string $message): never
{
    header('WWW-Authenticate: Bearer realm="api"');
    sendError(401, $message);
}

/** Az adatbázis-sort JSON-nak megfelelő típusokra alakítja (a DECIMAL sztringként érkezne). */
function formatStudent(array $row): array
{
    return [
        'id'              => (int) $row['id'],
        'name'            => $row['name'],
        'major'           => $row['major'],
        'gpa'             => (float) $row['gpa'],
        'enrollment_year' => (int) $row['enrollment_year'],
    ];
}

/** Ellenőrzi a hallgató adatait; a hibaüzenetek tömbjét adja vissza (üres = rendben). */
function validateStudent(array $d): array
{
    $errors = [];
    $name = is_string($d['name'] ?? null) ? trim($d['name']) : '';
    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'A név kötelező (legfeljebb 100 karakter).';
    }
    if (!in_array($d['major'] ?? null, MAJORS, true)) {
        $errors[] = 'Érvénytelen szak.';
    }
    $gpa = $d['gpa'] ?? null;
    if (!is_numeric($gpa) || $gpa < 1 || $gpa > 10) {
        $errors[] = 'Az átlag 1 és 10 közötti szám legyen.';
    }
    $year = $d['enrollment_year'] ?? null;
    if (filter_var($year, FILTER_VALIDATE_INT) === false || $year < 2000 || $year > (int) date('Y')) {
        $errors[] = 'A beiratkozás éve érvénytelen.';
    }
    return $errors;
}

/** CORS-fejlécek beállítása; az OPTIONS (preflight) kérésre itt válaszolunk. */
function handleCors(): void
{
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}

/** Az Authorization fejléc "Bearer ..." részéből a tokent adja vissza, vagy null-t (kész). */
function getBearerToken(): ?string
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($header === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $name => $value) {
            if (strtolower($name) === 'authorization') {
                $header = $value;
            }
        }
    }
    return preg_match('/^Bearer\s+(\S+)$/i', $header, $m) ? $m[1] : null;
}

/** Védett végpontok elején hívjuk: érvénytelen vagy hiányzó token esetén 401, különben a felhasználó. */
function requireToken(PDO $pdo): array
{
    $token = getBearerToken();
    if ($token === null) {
        unauthorized('Hiányzó vagy hibás Authorization fejléc');
    }

    $stmt = $pdo->prepare('SELECT id, username FROM users WHERE api_token = :hash');
    $stmt->execute([':hash' => hash('sha256', $token)]);
    $user = $stmt->fetch();

    if (!$user) {
        unauthorized('Érvénytelen token');
    }
    return $user;
}
