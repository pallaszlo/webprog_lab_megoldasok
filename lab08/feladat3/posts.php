<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'Auth.php';

$auth = new Auth();

// Jogosultság ellenőrzés
if (!$auth->hasPermission($_SESSION['user_id'], 'view_post')) {
    http_response_code(403);
    die("403 Forbidden - You don't have permission to view posts.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Posts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="content">
        <h1>Posts</h1>

        <div class="post">
            <h3>Sample Post 1</h3>
            <p>This is a sample post. In a real application, posts would be fetched from the database.</p>
            <small>Posted by: Demo User</small>
        </div>

        <div class="post">
            <h3>Sample Post 2</h3>
            <p>Another sample post to demonstrate the view_post permission.</p>
            <small>Posted by: Demo User</small>
        </div>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
