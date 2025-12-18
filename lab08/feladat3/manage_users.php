<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'Auth.php';

$auth = new Auth();

// Jogosultság ellenőrzés
if (!$auth->hasPermission($_SESSION['user_id'], 'manage_users')) {
    http_response_code(403);
    die("403 Forbidden - You don't have permission to manage users.");
}

$message = '';

// Szerepkör módosítása
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_role'])) {
    $user_id = $_POST['user_id'] ?? 0;
    $role_id = $_POST['role_id'] ?? 0;

    if ($user_id && $role_id) {
        $auth->updateUserRole($user_id, $role_id);
        $message = "User role updated successfully!";
    }
}

// Felhasználó törlése
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'] ?? 0;

    if ($user_id && $user_id != $_SESSION['user_id']) { // Ne törlhessük magunkat
        $auth->deleteUser($user_id);
        $message = "User deleted successfully!";
    } else {
        $message = "Cannot delete this user.";
    }
}

$users = $auth->getAllUsers();
$roles = $auth->getAllRoles();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="content">
        <h1>Manage Users</h1>
        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Current Role</th>
                    <th>Change Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['role_name']) ?></td>
                        <td>
                            <form method="post" style="display: flex; gap: 5px;">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <select name="role_id">
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= $role['id'] ?>" <?= $role['id'] == $user['role_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($role['role_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_role">Update</button>
                            </form>
                        </td>
                        <td>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                    <button type="submit" name="delete_user" class="delete" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            <?php else: ?>
                                <span style="color: #999;">(Current user)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
