<?php
session_start();

if (!isset($_SESSION['customer_id']) || $_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: login.php');
    exit;
}

require_once 'Customer.php';
require_once 'Transaction.php';

$error = '';
$success = false;

try {
    $customer = new Customer();
    $transaction = new Transaction();

    $sender_id = $_SESSION['customer_id'];
    $receiver_username = $_POST['receiver'] ?? '';
    $amount = floatval($_POST['amount'] ?? 0);

    // Sender adatainak lekérése
    $sender = $customer->getById($sender_id);

    // Receiver adatainak lekérése
    $receiver = $customer->getByUsername($receiver_username);

    // Validálás
    if (!$receiver) {
        $error = "Receiver not found!";
    } elseif ($sender_id == $receiver['id']) {
        $error = "Cannot send money to yourself!";
    } elseif ($amount <= 0) {
        $error = "Amount must be greater than 0!";
    } elseif ($sender['balance'] < $amount) {
        $error = "Insufficient balance!";
    } else {
        // Tranzakció létrehozása
        $transaction->create($sender_id, $receiver['id'], $amount);
        $success = true;
    }
} catch (Exception $e) {
    $error = "Transaction failed: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Transfer Result</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($success): ?>
            <div class="success">✓ Transfer successful!</div>
        <?php else: ?>
            <div class="error">✗ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <a href="account.php">Back to Account</a>
    </div>
</body>
</html>
