<?php
// Átutalás feldolgozása - MEGOLDÁS (csak POST)
require_once 'src/Database.php';
require_once 'src/Bank.php';
require_once 'helpers.php';

$userId = requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: account.php');
    exit;
}

$receiver = trim($_POST['receiver'] ?? '');
$amount   = filter_var($_POST['amount'] ?? '', FILTER_VALIDATE_INT);

try {
    if ($amount === false) {
        throw new BankException('Az összeg legyen egész szám.');
    }

    $bank = new Bank(Database::getConnection());
    $bank->transfer($userId, $receiver, $amount);

    $_SESSION['flash'] = ['ok', 'Az átutalás sikerült.'];
} catch (BankException $e) {
    $_SESSION['flash'] = ['error', $e->getMessage()];          // szabálysértés: az üzenet megmutatható
} catch (Throwable $e) {
    error_log($e->getMessage());                                // váratlan hiba: a részleteket nem mutatjuk
    $_SESSION['flash'] = ['error', 'Váratlan hiba történt, az átutalás nem hajtódott végre.'];
}

header('Location: account.php');
exit;
