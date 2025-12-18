<?php
require_once 'Database.php';
//require_once 'DatabaseSingleton.php';
require_once 'Student.php';

$database = new Database();
$conn = $database->connect();

//$db = DatabaseSingleton::getInstance();
//$conn = $db->getConnection();

$student = new Student($conn);
$students = $student->getAll();
print_r($students);
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hallgatók - OOP Verzió</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        h2 { margin-top: 30px; }
    </style>
</head>
<body>
    <h1>Hallgatók Listája - OOP Verzió</h1>

    <?php if (!empty($students)): ?>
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
                <?php foreach($students as $row): ?>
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
        <p>Nincsenek hallgatók az adatbázisban.</p>
    <?php endif; ?>

    <h2>Hallgatók Száma Szakonként</h2>
    <?php
    $counts = $student->countByMajor();
    if (!empty($counts)): ?>
        <table>
            <thead>
                <tr>
                    <th>Szak</th>
                    <th>Hallgatók Száma</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($counts as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['major']); ?></td>
                        <td><?php echo htmlspecialchars($row['count']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
