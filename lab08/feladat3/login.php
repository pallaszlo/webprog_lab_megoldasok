<?php
require_once 'Auth.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $auth = new Auth();

    $user = $auth->login($_POST["username"], $_POST["password"]);

    if ($user) {
        session_start();
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role_id"] = $user["role_id"];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>RBAC System - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login">
    <div>
        <h1>RBAC System</h1>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
        <div class="info">
            <strong>Test accounts:</strong><br>
            admin_user / admin123<br>
            editor_user / editor123<br>
            viewer_user / viewer123
        </div>
    </div>
</div>
</body>
</html>
