<?php
session_start();

// Ellenőrizz a session-t
if (!isset($_SESSION['customer_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'Customer.php';
require_once 'Transaction.php';

$customer = new Customer();
$transaction = new Transaction();

$customer_id = $_SESSION["customer_id"];
$user = $customer->getById($customer_id);
$transactions = $transaction->getByCustomer($customer_id);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Welcome, <?= htmlspecialchars($user['username']) ?></h1>
                <p>Your Balance: <span class="balance">$<?= number_format($user['balance'], 2) ?></span></p>
            </div>
            <div>
                <a href="account.php">Refresh</a>
                <a href="logout.php" class="logout">Logout</a>
            </div>
        </div>

        <h2>Make a Transfer</h2>
        <form method='post' action='transfer.php'>
            <input type='text' name='receiver' placeholder="Receiver username" required>
            <input type='number' name='amount' step="0.01" placeholder="Amount" required>
            <button type='submit'>Transfer</button>
        </form>

        <h2>Transaction History</h2>
        <?php if (count($transactions) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Amount</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                        <tr>
                            <td><?= htmlspecialchars($t['transaction_date']) ?></td>
                            <td><?= htmlspecialchars($t['sender_name']) ?></td>
                            <td><?= htmlspecialchars($t['receiver_name']) ?></td>
                            <td><?= number_format($t['amount'], 2) ?></td>
                            <td>
                                <?php if ($t['sender_id'] == $customer_id): ?>
                                    <span class="expense">Sent -$<?= number_format($t['amount'], 2) ?></span>
                                <?php else: ?>
                                    <span class="income">Received +$<?= number_format($t['amount'], 2) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No transactions yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
