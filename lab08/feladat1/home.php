<?php
session_start();

// Session védelem - ellenőrzés, hogy a felhasználó be van-e jelentkezve
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Home Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome Page</h1>
        <p>Welcome back, <?=$_SESSION['name']?>!</p>
        <a href="profile.php">Profile</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</body>
</html>
