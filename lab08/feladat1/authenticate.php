<?php
session_start();

$con = new mysqli('localhost', 'root', '', 'mylogin');
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
$con->set_charset('utf8mb4');

// Ellenőrzés: username és password POST paraméterek léteznek-e
if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header('Location: login.php');
    exit;
}

// Prepared statement a felhasználó lekérdezésére
$stmt = $con->prepare('SELECT id, password FROM accounts WHERE username = ?');
$stmt->bind_param('s', $_POST['username']);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($id, $password);
    $stmt->fetch();

    // Jelszó ellenőrzés password_verify() függvénnyel
    if (password_verify($_POST['password'], $password)) {
        // Session változók beállítása
        $_SESSION['loggedin'] = TRUE;
        $_SESSION['name'] = $_POST['username'];
        $_SESSION['id'] = $id;

        // Átirányítás home.php-ra
        header('Location: home.php');
        exit;
    } else {
        echo 'Incorrect username and/or password!<br>';
        echo '<a href="login.php">Back to login</a>';
    }
} else {
    echo 'Incorrect username and/or password!<br>';
    echo '<a href="login.php">Back to login</a>';
}

$stmt->close();
$con->close();
?>
