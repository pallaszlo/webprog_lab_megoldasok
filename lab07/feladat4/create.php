<?php
require_once 'db_connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $major = $_POST['major'] ?? '';
    $grade = $_POST['grade'] ?? '';
    $enrollment_year = $_POST['enrollment_year'] ?? '';

    if (!empty($name) && !empty($major) && !empty($grade) && !empty($enrollment_year)) {
        $stmt = $conn->prepare("INSERT INTO students (name, major, grade, enrollment_year) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $name, $major, $grade, $enrollment_year);

        if ($stmt->execute()) {
            header('Location: list.php');
            exit;
        } else {
            $message = "Hiba: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Minden mező kitöltése kötelező!";
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Új Hallgató</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { max-width: 500px; }
        div { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #45a049; }
        a { color: #0066cc; text-decoration: none; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Új Hallgató Hozzáadása</h1>

    <?php if ($message): ?>
        <p class="error"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label for="name">Név:</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div>
            <label for="major">Szak:</label>
            <select id="major" name="major" required>
                <option value="">-- Válassz szakot --</option>
                <option value="Computer Science">Computer Science</option>
                <option value="Mathematics">Mathematics</option>
                <option value="Physics">Physics</option>
                <option value="Chemistry">Chemistry</option>
                <option value="Biology">Biology</option>
            </select>
        </div>

        <div>
            <label for="grade">Átlag (1-10):</label>
            <input type="number" id="grade" name="grade" step="0.01" min="1" max="10" required>
        </div>

        <div>
            <label for="enrollment_year">Beiratkozás Éve:</label>
            <input type="number" id="enrollment_year" name="enrollment_year" min="2020" max="2025" required>
        </div>

        <button type="submit">Hozzáadás</button>
        <a href="list.php">Vissza a listához</a>
    </form>
</body>
</html>
