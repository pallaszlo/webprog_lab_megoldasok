<?php
session_start();

// Session védelem
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

$con = new mysqli('localhost', 'root', '', 'mylogin');
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
$con->set_charset('utf8mb4');

// Prepared statement-tel lekérjük a felhasználó adatait az id alapján
$stmt = $con->prepare('SELECT email FROM accounts WHERE id = ?');
$stmt->bind_param('i', $_SESSION['id']);
$stmt->execute();
$stmt->bind_result($email);
$stmt->fetch();
$stmt->close();
$con->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Profile Page</h2>
        <p><strong>Username:</strong> <?=$_SESSION['name']?></p>
        <p><strong>Email:</strong> <?=$email?></p>
        <a href="home.php">Back to Home</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</body>
</html>
