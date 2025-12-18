<?php
/**
 * Students REST API
 * 
 * Endpoints:
 * GET    /students       - Összes hallgató listázása
 * GET    /students/{id}  - Egy hallgató lekérdezése
 * POST   /students       - Új hallgató létrehozása
 * PUT    /students/{id}  - Hallgató frissítése
 * DELETE /students/{id}  - Hallgató törlése
 */

// Fájlok beillesztése
require_once 'config.php';
require_once 'helpers.php';

// HTTP metódus és ID lekérése
$requestMethod = $_SERVER['REQUEST_METHOD'];
$studentId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Routing a HTTP metódus alapján
switch ($requestMethod) {
    case 'GET':
        if ($studentId > 0) {
            getStudent($studentId);
        } else {
            getStudents();
        }
        break;
        
    case 'POST':
        createStudent();
        break;
        
    case 'PUT':
        if ($studentId > 0) {
            updateStudent($studentId);
        } else {
            sendError(400, 'Student ID is required for update');
        }
        break;
        
    case 'DELETE':
        if ($studentId > 0) {
            deleteStudent($studentId);
        } else {
            sendError(400, 'Student ID is required for deletion');
        }
        break;
        
    default:
        sendError(405, 'Method Not Allowed');
}

/**
 * GET /students - Összes hallgató listázása
 * Query paraméterek: major, enrollment_year, sort, order
 */
function getStudents() {
    global $connection;
    
    // Query paraméterek lekérése
    $major = isset($_GET['major']) ? trim($_GET['major']) : '';
    $enrollmentYear = isset($_GET['enrollment_year']) ? intval($_GET['enrollment_year']) : 0;
    $sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'id';
    $order = isset($_GET['order']) && strtoupper($_GET['order']) === 'ASC' ? 'ASC' : 'DESC';
    
    // Engedélyezett rendezési mezők
    $allowedSortFields = ['id', 'name', 'major', 'grade', 'enrollment_year'];
    if (!in_array($sortBy, $allowedSortFields)) {
        $sortBy = 'id';
    }
    
    // Query építése
    $query = "SELECT id, name, major, grade, enrollment_year FROM students WHERE 1=1";
    $params = [];
    $types = '';
    
    // Szűrés szak szerint
    if (!empty($major)) {
        $query .= " AND major LIKE ?";
        $params[] = "%{$major}%";
        $types .= 's';
    }
    
    // Szűrés beiratkozási év szerint
    if ($enrollmentYear > 0) {
        $query .= " AND enrollment_year = ?";
        $params[] = $enrollmentYear;
        $types .= 'i';
    }
    
    // Rendezés hozzáadása
    $query .= " ORDER BY {$sortBy} {$order}";
    
    // Prepared statement
    $stmt = $connection->prepare($query);
    
    if (!$stmt) {
        sendError(500, 'Database error', ['error' => $connection->error]);
    }
    
    // Paraméterek binding (ha vannak)
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    // Végrehajtás
    if (!$stmt->execute()) {
        sendError(500, 'Query execution failed', ['error' => $stmt->error]);
    }
    
    $result = $stmt->get_result();
    $students = [];
    
    while ($row = $result->fetch_assoc()) {
        $students[] = [
            'id' => intval($row['id']),
            'name' => $row['name'],
            'major' => $row['major'],
            'grade' => floatval($row['grade']),
            'enrollment_year' => intval($row['enrollment_year'])
        ];
    }
    
    $stmt->close();
    
    sendResponse(200, [
        'students' => $students,
        'count' => count($students)
    ], 'Students retrieved successfully');
}

/**
 * GET /students/{id} - Egy hallgató lekérdezése
 */
function getStudent($id) {
    global $connection;
    
    $query = "SELECT id, name, major, grade, enrollment_year 
              FROM students WHERE id = ? LIMIT 1";
    
    $stmt = $connection->prepare($query);
    
    if (!$stmt) {
        sendError(500, 'Database error', ['error' => $connection->error]);
    }
    
    $stmt->bind_param('i', $id);
    
    if (!$stmt->execute()) {
        sendError(500, 'Query execution failed', ['error' => $stmt->error]);
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        sendError(404, 'Student not found', ['student_id' => $id]);
    }
    
    $student = $result->fetch_assoc();
    $stmt->close();
    
    sendResponse(200, [
        'id' => intval($student['id']),
        'name' => $student['name'],
        'major' => $student['major'],
        'grade' => floatval($student['grade']),
        'enrollment_year' => intval($student['enrollment_year'])
    ], 'Student retrieved successfully');
}

/**
 * POST /students - Új hallgató létrehozása
 */
function createStudent() {
    global $connection;
    
    // JSON input beolvasása
    $input = getJsonInput();
    
    // Validálás
    $errors = validateStudentData($input);
    if (!empty($errors)) {
        sendError(400, 'Validation failed', $errors);
    }
    
    // Insert query
    $query = "INSERT INTO students (name, major, grade, enrollment_year) 
              VALUES (?, ?, ?, ?)";
    
    $stmt = $connection->prepare($query);
    
    if (!$stmt) {
        sendError(500, 'Database error', ['error' => $connection->error]);
    }
    
    $stmt->bind_param('ssdi',
        $input['name'],
        $input['major'],
        $input['grade'],
        $input['enrollment_year']
    );
    
    if (!$stmt->execute()) {
        sendError(500, 'Failed to create student', ['error' => $stmt->error]);
    }
    
    $newId = $connection->insert_id;
    $stmt->close();
    
    // Létrehozott hallgató visszaadása
    sendResponse(201, [
        'id' => $newId,
        'name' => $input['name'],
        'major' => $input['major'],
        'grade' => floatval($input['grade']),
        'enrollment_year' => intval($input['enrollment_year'])
    ], 'Student created successfully');
}

/**
 * PUT /students/{id} - Hallgató frissítése
 */
function updateStudent($id) {
    global $connection;
    
    // Ellenőrizzük, hogy létezik-e a hallgató
    $checkQuery = "SELECT id FROM students WHERE id = ? LIMIT 1";
    $checkStmt = $connection->prepare($checkQuery);
    $checkStmt->bind_param('i', $id);
    $checkStmt->execute();
    
    if ($checkStmt->get_result()->num_rows === 0) {
        $checkStmt->close();
        sendError(404, 'Student not found', ['student_id' => $id]);
    }
    $checkStmt->close();
    
    // JSON input beolvasása
    $input = getJsonInput();
    
    // Validálás
    $errors = validateStudentData($input, false); // PUT = teljes objektum
    if (!empty($errors)) {
        sendError(400, 'Validation failed', $errors);
    }
    
    // Update query
    $query = "UPDATE students 
              SET name = ?, major = ?, grade = ?, enrollment_year = ? 
              WHERE id = ?";
    
    $stmt = $connection->prepare($query);
    
    if (!$stmt) {
        sendError(500, 'Database error', ['error' => $connection->error]);
    }
    
    $stmt->bind_param('ssdii',
        $input['name'],
        $input['major'],
        $input['grade'],
        $input['enrollment_year'],
        $id
    );
    
    if (!$stmt->execute()) {
        sendError(500, 'Failed to update student', ['error' => $stmt->error]);
    }
    
    $stmt->close();
    
    sendResponse(200, [
        'id' => $id,
        'name' => $input['name'],
        'major' => $input['major'],
        'grade' => floatval($input['grade']),
        'enrollment_year' => intval($input['enrollment_year'])
    ], 'Student updated successfully');
}

/**
 * DELETE /students/{id} - Hallgató törlése
 */
function deleteStudent($id) {
    global $connection;
    
    // Ellenőrizzük, hogy létezik-e a hallgató
    $checkQuery = "SELECT id, name FROM students WHERE id = ? LIMIT 1";
    $checkStmt = $connection->prepare($checkQuery);
    $checkStmt->bind_param('i', $id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows === 0) {
        $checkStmt->close();
        sendError(404, 'Student not found', ['student_id' => $id]);
    }
    
    $student = $result->fetch_assoc();
    $checkStmt->close();
    
    // Törlés
    $query = "DELETE FROM students WHERE id = ?";
    $stmt = $connection->prepare($query);
    
    if (!$stmt) {
        sendError(500, 'Database error', ['error' => $connection->error]);
    }
    
    $stmt->bind_param('i', $id);
    
    if (!$stmt->execute()) {
        sendError(500, 'Failed to delete student', ['error' => $stmt->error]);
    }
    
    $stmt->close();
    
    sendResponse(200, [
        'id' => $id,
        'name' => $student['name']
    ], 'Student deleted successfully');
}