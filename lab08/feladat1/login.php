<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login">
    <div>
        <h1>Login</h1>
        <form action="authenticate.php" method="post">
            <input type="text" name="username"
                   placeholder="Username" required>
            <input type="password" name="password"
                   placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
        <p class="info">
            Test: username: test, password: test
        </p>
    </div>
</div>
</body>
</html>
