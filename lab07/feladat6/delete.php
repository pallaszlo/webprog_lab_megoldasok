<?php
require_once 'db_connect.php';

if (!isset($_GET['id'])) {
    die("Hallgató ID szükséges!");
}

$id = (int)$_GET['id'];

// Ellenőrizzük, hogy létezik-e a hallgató
$stmt = $conn->prepare("SELECT id FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("A hallgató nem található!");
}

$stmt->close();

// Törlés
$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header('Location: list.php');
    exit;
} else {
    echo "Hiba: " . $stmt->error;
}

$stmt->close();
?>
