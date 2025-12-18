<?php
require_once 'db_connect.php';

$results = [];
$search_performed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search_performed = true;

    $name = isset($_POST['name']) ? "%" . $_POST['name'] . "%" : "%";
    $major = isset($_POST['major']) && !empty($_POST['major']) ? $_POST['major'] : "";
    $grade = isset($_POST['grade']) ? (float)$_POST['grade'] : 0;
    $year = isset($_POST['year']) && !empty($_POST['year']) ? (int)$_POST['year'] : 0;

    // Dinamikus SQL lekérdezés felépítése
    $sql = "SELECT * FROM students WHERE name LIKE ?";
    $params = [$name];
    $types = "s";

    if (!empty($major)) {
        $sql .= " AND major = ?";
        $params[] = $major;
        $types .= "s";
    }

    if ($grade > 0) {
        $sql .= " AND grade >= ?";
        $params[] = $grade;
        $types .= "d";
    }

    if ($year > 0) {
        $sql .= " AND enrollment_year = ?";
        $params[] = $year;
        $types .= "i";
    }

    $sql .= " ORDER BY name ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
    $stmt->close();
}

// Szakok lekérése a dropdown számára
$majors_sql = "SELECT DISTINCT major FROM students ORDER BY major ASC";
$majors_result = $conn->query($majors_sql);
$majors = [];
while($row = $majors_result->fetch_assoc()) {
    $majors[] = $row['major'];
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hallgatók Keresése</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .search-form { background-color: #f5f5f5; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #45a049; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .no-results { color: #666; padding: 20px; }
    </style>
</head>
<body>
    <h1>Hallgatók Keresése és Szűrése</h1>

    <div class="search-form">
        <form method="POST">
            <div class="form-group">
                <label for="name">Név (vagy részlete):</label>
                <input type="text" id="name" name="name" placeholder="pl. Kiss">
            </div>

            <div class="form-group">
                <label for="major">Szak:</label>
                <select id="major" name="major">
                    <option value="">-- Mind --</option>
                    <?php foreach($majors as $m): ?>
                        <option value="<?php echo htmlspecialchars($m); ?>"><?php echo htmlspecialchars($m); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="grade">Minimum Átlag:</label>
                <input type="number" id="grade" name="grade" step="0.01" min="1" max="10" placeholder="pl. 8.0">
            </div>

            <div class="form-group">
                <label for="year">Beiratkozás Éve:</label>
                <input type="number" id="year" name="year" min="2000" max="2025" placeholder="pl. 2022">
            </div>

            <button type="submit">Keresés</button>
        </form>
    </div>

    <?php if ($search_performed): ?>
        <?php if (!empty($results)): ?>
            <h2>Keresési Eredmények (<?php echo count($results); ?> találat)</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Név</th>
                        <th>Szak</th>
                        <th>Átlag</th>
                        <th>Beiratkozás Éve</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($results as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['major']); ?></td>
                            <td><?php echo htmlspecialchars($row['grade']); ?></td>
                            <td><?php echo htmlspecialchars($row['enrollment_year']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-results">Nem találtunk hallgatókat az adott feltételeknek megfelelően.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
