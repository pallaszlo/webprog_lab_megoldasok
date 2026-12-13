<?php
// Hallgató törlése - MEGOLDÁS (csak POST kéréssel)
require_once 'src/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Törölni csak POST kéréssel lehet.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $stmt = Database::getConnection()->prepare('DELETE FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

header('Location: list.php');
exit;
