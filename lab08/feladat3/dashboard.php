<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'Auth.php';
require_once 'middleware.php';

$auth = new Auth();

$user = $auth->getUserById($_SESSION['user_id']);
$role = $auth->getUserRole($_SESSION['user_id']);
$permissions = $auth->getRolePermissions($user['role_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Welcome, <?= htmlspecialchars($user['username']) ?></h1>
            <p>Role: <span class="role-badge"><?= htmlspecialchars($role) ?></span></p>
        </div>
        <div>
            <a href="logout.php" style="display: inline-block; padding: 10px 20px; background: #f44336; color: white; text-decoration: none; border-radius: 3px;">Logout</a>
        </div>
    </div>

    <nav>
        <h3>Menu</h3>
        <?php if ($auth->hasPermission($_SESSION['user_id'], 'view_post')): ?>
            <a href="posts.php">View Posts</a>
        <?php endif; ?>

        <?php if ($auth->hasPermission($_SESSION['user_id'], 'create_post')): ?>
            <a href="create_post.php">Create Post</a>
        <?php endif; ?>

        <?php if ($auth->hasPermission($_SESSION['user_id'], 'edit_post')): ?>
            <a href="edit_post.php">Edit Posts</a>
        <?php endif; ?>

        <?php if ($auth->hasPermission($_SESSION['user_id'], 'delete_post')): ?>
            <a href="delete_post.php">Delete Posts</a>
        <?php endif; ?>

        <?php if ($auth->hasPermission($_SESSION['user_id'], 'manage_users')): ?>
            <a href="manage_users.php">Manage Users</a>
        <?php endif; ?>
    </nav>

    <div class="content">
        <h2>Your Permissions</h2>
        <div class="permissions-list">
            <?php if (count($permissions) > 0): ?>
                <?php foreach ($permissions as $perm): ?>
                    <div class="permission-item">
                        <span class="permission-name"><?= htmlspecialchars($perm['permission_name']) ?></span>
                        <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">
                            <?= htmlspecialchars($perm['description']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No permissions assigned.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
