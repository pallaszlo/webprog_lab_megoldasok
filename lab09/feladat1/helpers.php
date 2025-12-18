<?php
/**
 * Segédfüggvények a REST API-hoz
 */

/**
 * Sikeres válasz küldése
 * 
 * @param int $code HTTP státuszkód
 * @param mixed $data Visszaküldendő adatok
 * @param string $message Üzenet
 */
function sendResponse($code, $data, $message = '') {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    
    $response = [
        'status' => 'success',
        'code' => $code,
        'data' => $data
    ];
    
    if (!empty($message)) {
        $response['message'] = $message;
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Hiba válasz küldése
 * 
 * @param int $code HTTP státuszkód
 * @param string $message Hibaüzenet
 * @param array $details Részletes hibainformációk (opcionális)
 */
function sendError($code, $message, $details = []) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    
    $response = [
        'status' => 'error',
        'code' => $code,
        'message' => $message
    ];
    
    if (!empty($details)) {
        $response['details'] = $details;
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * JSON input beolvasása (PUT, POST, PATCH kéréseknél)
 * 
 * @return array Dekódolt JSON adat
 */
function getJsonInput() {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        sendError(400, 'Invalid JSON format', [
            'json_error' => json_last_error_msg()
        ]);
    }
    
    return $data ?? [];
}

/**
 * Hallgató adatok validálása
 * 
 * @param array $data Validálandó adatok
 * @param bool $isUpdate Frissítés módban van-e (nem minden mező kötelező)
 * @return array Hibák tömbje (üres ha nincs hiba)
 */
function validateStudentData($data, $isUpdate = false) {
    $errors = [];
    
    // Név validálás
    if (!$isUpdate || isset($data['name'])) {
        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        } elseif (strlen($data['name']) > 100) {
            $errors['name'] = 'Name must not exceed 100 characters';
        } elseif (strlen($data['name']) < 2) {
            $errors['name'] = 'Name must be at least 2 characters';
        }
    }
    
    // Szak validálás
    if (!$isUpdate || isset($data['major'])) {
        if (empty($data['major'])) {
            $errors['major'] = 'Major is required';
        } elseif (strlen($data['major']) > 50) {
            $errors['major'] = 'Major must not exceed 50 characters';
        }
    }
    
    // Átlag validálás
    if (!$isUpdate || isset($data['grade'])) {
        if (!isset($data['grade']) || $data['grade'] === '') {
            $errors['grade'] = 'Grade is required';
        } elseif (!is_numeric($data['grade'])) {
            $errors['grade'] = 'Grade must be a number';
        } elseif ($data['grade'] < 1 || $data['grade'] > 10) {
            $errors['grade'] = 'Grade must be between 1 and 10';
        }
    }
    
    // Beiratkozási év validálás
    if (!$isUpdate || isset($data['enrollment_year'])) {
        if (empty($data['enrollment_year'])) {
            $errors['enrollment_year'] = 'Enrollment year is required';
        } elseif (!is_numeric($data['enrollment_year'])) {
            $errors['enrollment_year'] = 'Enrollment year must be a valid year';
        } else {
            $year = intval($data['enrollment_year']);
            $currentYear = intval(date('Y'));
            if ($year < 1900 || $year > $currentYear + 1) {
                $errors['enrollment_year'] = "Enrollment year must be between 1900 and " . ($currentYear + 1);
            }
        }
    }
    
    return $errors;
}

/**
 * Request method ellenőrzése
 * 
 * @param string|array $allowedMethods Engedélyezett metódus(ok)
 */
function checkRequestMethod($allowedMethods) {
    $requestMethod = $_SERVER['REQUEST_METHOD'];
    
    if (is_string($allowedMethods)) {
        $allowedMethods = [$allowedMethods];
    }
    
    if (!in_array($requestMethod, $allowedMethods)) {
        sendError(405, 'Method Not Allowed', [
            'allowed_methods' => $allowedMethods
        ]);
    }
}