<?php
// Számla: egyenleg, előzmények, átutalás - MEGOLDÁS
require_once 'src/Database.php';
require_once 'helpers.php';

$userId = requireLogin();
$pdo = Database::getConnection();

// A bejelentkezett felhasználó adatai
$stmt = $pdo->prepare('SELECT username, email, balance FROM accounts WHERE id = :id');
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch();

// Az utolsó 10 tranzakció (küldőként vagy fogadóként)
$stmt = $pdo->prepare(
    'SELECT t.amount, t.created_at, s.username AS sender, r.username AS receiver
     FROM transactions t
     INNER JOIN accounts s ON s.id = t.sender_id
     INNER JOIN accounts r ON r.id = t.receiver_id
     WHERE t.sender_id = :id1 OR t.receiver_id = :id2
     ORDER BY t.id DESC
     LIMIT 10'
);
$stmt->execute([':id1' => $userId, ':id2' => $userId]);
$history = $stmt->fetchAll();

// Egyszeri üzenet az átutalás után (kész)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Számla</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 30px auto; padding: 0 12px; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { border: 1px solid #bbb; padding: 6px 10px; text-align: left; }
        th { background: #eef; }
        .error { color: #b00020; }
        .ok { color: #1b7a1b; }
        .field { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Üdv, <?= htmlspecialchars($user['username']) ?>!</h1>
    <p>E-mail: <?= htmlspecialchars($user['email']) ?> | <a href="logout.php">Kijelentkezés</a></p>
    <h2>Egyenleg: <?= number_format((int) $user['balance'], 0, ',', ' ') ?> lei</h2>

    <?php if ($flash): ?>
        <p class="<?= htmlspecialchars($flash[0]) ?>"><?= htmlspecialchars($flash[1]) ?></p>
    <?php endif; ?>

    <h2>Átutalás</h2>
    <form method="POST" action="transfer.php">
        <div class="field">
            <label>Címzett felhasználóneve:<br><input type="text" name="receiver" required></label>
        </div>
        <div class="field">
            <label>Összeg (lei):<br><input type="number" name="amount" min="1" step="1" required></label>
        </div>
        <button type="submit">Átutal</button>
    </form>

    <h2>Utolsó tranzakciók</h2>
    <?php if (!$history): ?>
        <p>Még nincs tranzakció.</p>
    <?php else: ?>
    <table>
        <tr><th>Időpont</th><th>Küldő</th><th>Fogadó</th><th>Összeg</th></tr>
        <?php foreach ($history as $t): ?>
        <tr>
            <td><?= htmlspecialchars($t['created_at']) ?></td>
            <td><?= htmlspecialchars($t['sender']) ?></td>
            <td><?= htmlspecialchars($t['receiver']) ?></td>
            <td><?= number_format((int) $t['amount'], 0, ',', ' ') ?> lei</td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</body>
</html>
