<?php
// POST /api/login.php - bejelentkezés, a válasz egy Bearer token - MEGOLDÁS
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/helpers.php';

handleCors();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST, OPTIONS');
    sendError(405, 'Csak POST kérés engedélyezett');
}

$data     = getJsonInput();
$username = trim((string) ($data['username'] ?? ''));
$password = (string) ($data['password'] ?? '');

$pdo  = Database::getConnection();
$stmt = $pdo->prepare('SELECT id, password FROM users WHERE username = :u');
$stmt->execute([':u' => $username]);
$user = $stmt->fetch();

// Hiba esetén ugyanaz az üzenet, akár a név, akár a jelszó rossz (mint a 8. laboron)
if (!$user || !password_verify($password, $user['password'])) {
    sendError(401, 'Hibás felhasználónév vagy jelszó');
}

$token = bin2hex(random_bytes(32));                    // 64 karakteres véletlen token
$stmt  = $pdo->prepare('UPDATE users SET api_token = :hash WHERE id = :id');
$stmt->execute([':hash' => hash('sha256', $token), ':id' => $user['id']]);

sendJson(['token' => $token, 'token_type' => 'Bearer']);
