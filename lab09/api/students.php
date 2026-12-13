<?php
// Students REST API - MEGOLDÁS
//
//   GET    /api/students.php        összes hallgató (?major=...&sort=...&order=...)
//   GET    /api/students.php/5      egy hallgató
//   POST   /api/students.php        új hallgató (token kell)
//   PUT    /api/students.php/5      hallgató módosítása (token kell)
//   DELETE /api/students.php/5      hallgató törlése (token kell)

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/helpers.php';

handleCors();

$pdo    = Database::getConnection();
$method = $_SERVER['REQUEST_METHOD'];

// Az azonosító az URL végén áll: /api/students.php/5  ->  PATH_INFO = "/5"
$path = trim($_SERVER['PATH_INFO'] ?? '', '/');
if ($path !== '' && !ctype_digit($path)) {
    sendError(404, 'Ismeretlen erőforrás');
}
$id = $path === '' ? null : (int) $path;

switch ($method) {
    case 'GET':
        $id === null ? getStudents($pdo) : getStudent($pdo, $id);
        break;
    case 'POST':
        $id === null ? createStudent($pdo) : sendError(405, 'POST csak a gyűjteményre küldhető');
        break;
    case 'PUT':
        $id !== null ? updateStudent($pdo, $id) : sendError(400, 'A módosításhoz azonosító kell');
        break;
    case 'PATCH':
        $id !== null ? patchStudent($pdo, $id) : sendError(400, 'A módosításhoz azonosító kell');
        break;
    case 'DELETE':
        $id !== null ? deleteStudent($pdo, $id) : sendError(400, 'A törléshez azonosító kell');
        break;
    default:
        header('Allow: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        sendError(405, 'A metódus nem engedélyezett');
}

/** GET /students - lista, opcionális szűréssel és rendezéssel (KÉSZ minta). */
function getStudents(PDO $pdo): never
{
    // A lekérdezési paraméterek sztringek legyenek (a ?order[]=desc tömböt adna, és hibát okozna)
    foreach (['major', 'sort', 'order'] as $name) {
        if (!is_string($_GET[$name] ?? '')) {
            sendError(400, "A(z) $name paraméter sztring legyen");
        }
    }

    $sql    = 'SELECT id, name, major, gpa, enrollment_year FROM students';
    $params = [];

    if (!empty($_GET['major'])) {
        $sql .= ' WHERE major = :major';
        $params[':major'] = $_GET['major'];
    }

    // Az ORDER BY-t nem lehet paraméterként átadni, ezért csak engedélyezett értékek kerülhetnek bele
    $sortable = ['name', 'gpa', 'enrollment_year'];
    $sort     = in_array($_GET['sort'] ?? '', $sortable, true) ? $_GET['sort'] : 'id';
    $order    = strtolower($_GET['order'] ?? '') === 'desc' ? 'DESC' : 'ASC';
    $sql .= " ORDER BY $sort $order";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $students = array_map('formatStudent', $stmt->fetchAll());

    sendJson(['data' => $students, 'count' => count($students)]);
}

/** GET /students/{id} - egy hallgató, vagy 404. */
function getStudent(PDO $pdo, int $id): never
{
    $stmt = $pdo->prepare('SELECT id, name, major, gpa, enrollment_year FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();

    if (!$row) {
        sendError(404, 'Nincs ilyen hallgató');
    }
    sendJson(formatStudent($row));
}

/** POST /students - új hallgató: 201 Created + Location fejléc + a létrehozott erőforrás. */
function createStudent(PDO $pdo): never
{
    requireToken($pdo);

    $data   = getJsonInput();
    $errors = validateStudent($data);
    if ($errors) {
        sendError(422, 'Érvénytelen adatok', $errors);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO students (name, major, gpa, enrollment_year) VALUES (:name, :major, :gpa, :year)'
    );
    $stmt->execute([
        ':name'  => trim($data['name']),
        ':major' => $data['major'],
        ':gpa'   => $data['gpa'],
        ':year'  => $data['enrollment_year'],
    ]);
    $newId = (int) $pdo->lastInsertId();

    header('Location: ' . $_SERVER['SCRIPT_NAME'] . '/' . $newId);
    sendJson([
        'id'              => $newId,
        'name'            => trim($data['name']),
        'major'           => $data['major'],
        'gpa'             => (float) $data['gpa'],
        'enrollment_year' => (int) $data['enrollment_year'],
    ], 201);
}

/** PUT /students/{id} - teljes módosítás: 200 + a módosított erőforrás, vagy 404. */
function updateStudent(PDO $pdo, int $id): never
{
    requireToken($pdo);

    $stmt = $pdo->prepare('SELECT id FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);
    if (!$stmt->fetch()) {
        sendError(404, 'Nincs ilyen hallgató');
    }

    $data   = getJsonInput();
    $errors = validateStudent($data);
    if ($errors) {
        sendError(422, 'Érvénytelen adatok', $errors);
    }

    $stmt = $pdo->prepare(
        'UPDATE students SET name = :name, major = :major, gpa = :gpa, enrollment_year = :year WHERE id = :id'
    );
    $stmt->execute([
        ':name'  => trim($data['name']),
        ':major' => $data['major'],
        ':gpa'   => $data['gpa'],
        ':year'  => $data['enrollment_year'],
        ':id'    => $id,
    ]);

    getStudent($pdo, $id);
}

/** PATCH /students/{id} - részleges módosítás: csak a küldött mezők változnak. */
function patchStudent(PDO $pdo, int $id): never
{
    requireToken($pdo);

    $stmt = $pdo->prepare('SELECT id, name, major, gpa, enrollment_year FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if (!$row) {
        sendError(404, 'Nincs ilyen hallgató');
    }

    // a régi adatokra ráírjuk a küldött mezőket
    $data   = array_merge(formatStudent($row), getJsonInput());
    $errors = validateStudent($data);
    if ($errors) {
        sendError(422, 'Érvénytelen adatok', $errors);
    }

    $stmt = $pdo->prepare(
        'UPDATE students SET name = :name, major = :major, gpa = :gpa, enrollment_year = :year WHERE id = :id'
    );
    $stmt->execute([
        ':name'  => trim($data['name']),
        ':major' => $data['major'],
        ':gpa'   => $data['gpa'],
        ':year'  => $data['enrollment_year'],
        ':id'    => $id,
    ]);

    getStudent($pdo, $id);
}

/** DELETE /students/{id} - 204 No Content (nincs törzs), vagy 404. */
function deleteStudent(PDO $pdo, int $id): never
{
    requireToken($pdo);

    $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) {
        sendError(404, 'Nincs ilyen hallgató');
    }
    http_response_code(204);
    exit;
}
