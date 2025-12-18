<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'Auth.php';

$auth = new Auth();

// Jogosultság ellenőrzés
if (!$auth->hasPermission($_SESSION['user_id'], 'delete_post')) {
    http_response_code(403);
    die("403 Forbidden - You don't have permission to delete posts.");
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $post_id = $_POST['post_id'] ?? '';

    if ($post_id) {
        $message = "Post deleted successfully! (This is a demo - not stored in DB)";
    } else {
        $message = "Please select a post to delete.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete Posts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="content">
        <h1>Delete Posts</h1>
        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="post">
            <select name="post_id" required>
                <option value="">Select a post to delete</option>
                <option value="1">Sample Post 1</option>
                <option value="2">Sample Post 2</option>
            </select>
            <button type="submit">Delete Post</button>
        </form>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
