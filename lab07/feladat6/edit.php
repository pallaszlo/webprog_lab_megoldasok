<?php
require_once 'db_connect.php';

$message = '';
$student = null;

if (!isset($_GET['id'])) {
    die("Hallgató ID szükséges!");
}

$id = (int)$_GET['id'];

// Hallgató adatainak lekérése
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("A hallgató nem található!");
}

$student = $result->fetch_assoc();
$stmt->close();

// POST feldolgozása
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $major = $_POST['major'] ?? '';
    $grade = $_POST['grade'] ?? '';
    $enrollment_year = $_POST['enrollment_year'] ?? '';

    if (!empty($name) && !empty($major) && !empty($grade) && !empty($enrollment_year)) {
        $stmt = $conn->prepare("UPDATE students SET name=?, major=?, grade=?, enrollment_year=? WHERE id=?");
        $stmt->bind_param("ssdii", $name, $major, $grade, $enrollment_year, $id);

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
    <title>Hallgató Szerkesztése</title>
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
    <h1>Hallgató Szerkesztése</h1>

    <?php if ($message): ?>
        <p class="error"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label for="name">Név:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
        </div>

        <div>
            <label for="major">Szak:</label>
            <select id="major" name="major" required>
                <option value="">-- Válassz szakot --</option>
                <option value="Computer Science" <?php echo $student['major'] === 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                <option value="Mathematics" <?php echo $student['major'] === 'Mathematics' ? 'selected' : ''; ?>>Mathematics</option>
                <option value="Physics" <?php echo $student['major'] === 'Physics' ? 'selected' : ''; ?>>Physics</option>
                <option value="Chemistry" <?php echo $student['major'] === 'Chemistry' ? 'selected' : ''; ?>>Chemistry</option>
                <option value="Biology" <?php echo $student['major'] === 'Biology' ? 'selected' : ''; ?>>Biology</option>
            </select>
        </div>

        <div>
            <label for="grade">Átlag (1-10):</label>
            <input type="number" id="grade" name="grade" step="0.01" min="1" max="10" value="<?php echo htmlspecialchars($student['grade']); ?>" required>
        </div>

        <div>
            <label for="enrollment_year">Beiratkozás Éve:</label>
            <input type="number" id="enrollment_year" name="enrollment_year" min="2020" max="2025" value="<?php echo htmlspecialchars($student['enrollment_year']); ?>" required>
        </div>

        <button type="submit">Mentés</button>
        <a href="list.php">Vissza a listához</a>
    </form>
</body>
</html>
