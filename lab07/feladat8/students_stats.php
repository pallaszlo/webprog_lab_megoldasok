<?php
require_once 'db_connect.php';

// Hallgatók statisztikái LEFT JOIN-nal
$sql = "SELECT
    s.id,
    s.name,
    s.major,
    s.grade,
    COUNT(DISTINCT e.course_id) as total_courses,
    COALESCE(SUM(c.credits), 0) as total_credits,
    AVG(e.grade) as avg_course_grade
FROM students s
LEFT JOIN enrollments e ON s.id = e.student_id
LEFT JOIN courses c ON e.course_id = c.id
GROUP BY s.id, s.name, s.major, s.grade
ORDER BY s.name ASC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hallgatók Statisztikái</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        a { color: #0066cc; text-decoration: none; margin: 0 5px; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1>Hallgatók Statisztikái (LEFT JOIN)</h1>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Név</th>
                    <th>Szak</th>
                    <th>Átlag</th>
                    <th>Kurzusok Száma</th>
                    <th>Összes Kredit</th>
                    <th>Átlag Jegy</th>
                    <th>Műveletek</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['major']); ?></td>
                        <td><?php echo htmlspecialchars($row['grade']); ?></td>
                        <td><?php echo htmlspecialchars($row['total_courses']); ?></td>
                        <td><?php echo htmlspecialchars($row['total_credits']); ?></td>
                        <td><?php echo $row['avg_course_grade'] ? number_format($row['avg_course_grade'], 2) : '-'; ?></td>
                        <td>
                            <a href="student_courses.php?id=<?php echo $row['id']; ?>">Kurzusok</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nincsenek hallgatók az adatbázisban.</p>
    <?php endif; ?>
</body>
</html>
