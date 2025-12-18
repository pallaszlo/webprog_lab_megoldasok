<?php
require_once 'Customer.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer = new Customer();

    // Kérd le a felhasználót username alapján
    $user = $customer->getByUsername($_POST["username"]);

    // Ellenőrizd a jelszót
    if ($user && $customer->verifyPassword($_POST["password"], $user["password"])) {
        session_start();
        $_SESSION["customer_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: account.php");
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
    <title>Banking System - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login">
    <div>
        <h1>Banking System</h1>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
        <div class="info">
            Test accounts:<br>
            user1 / password1<br>
            user2 / password2
        </div>
    </div>
</div>
</body>
</html>
