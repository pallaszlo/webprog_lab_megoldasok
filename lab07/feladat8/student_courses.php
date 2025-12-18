<?php
require_once 'db_connect.php';

if (!isset($_GET['id'])) {
    die("Hallgató ID szükséges!");
}

$student_id = (int)$_GET['id'];

// Hallgató adatainak lekérése
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("A hallgató nem található!");
}

$student = $result->fetch_assoc();
$stmt->close();

// Hallgató kurzusainak lekérése JOIN-nal
$sql = "SELECT
    c.course_name,
    c.credits,
    c.instructor,
    e.grade,
    e.enrollment_date
FROM enrollments e
INNER JOIN courses c ON e.course_id = c.id
WHERE e.student_id = ?
ORDER BY e.enrollment_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$courses_result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hallgató Kurzusai</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .student-info { background-color: #f0f0f0; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .summary { background-color: #e8f5e9; padding: 15px; margin-top: 20px; border-radius: 5px; }
        a { color: #0066cc; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Hallgató Kurzusai</h1>

    <div class="student-info">
        <h2><?php echo htmlspecialchars($student['name']); ?></h2>
        <p><strong>Szak:</strong> <?php echo htmlspecialchars($student['major']); ?></p>
        <p><strong>Tanulmányi Átlag:</strong> <?php echo htmlspecialchars($student['grade']); ?></p>
        <p><strong>Beiratkozás Éve:</strong> <?php echo htmlspecialchars($student['enrollment_year']); ?></p>
    </div>

    <h2>Felvett Kurzusok</h2>

    <?php if ($courses_result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Kurzus Neve</th>
                    <th>Kredit</th>
                    <th>Oktató</th>
                    <th>Jegy</th>
                    <th>Beiratkozás Dátuma</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_courses = 0;
                $total_credits = 0;
                $grade_sum = 0;
                while($course = $courses_result->fetch_assoc()):
                    $total_courses++;
                    $total_credits += $course['credits'];
                    if ($course['grade']) {
                        $grade_sum += $course['grade'];
                    }
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                        <td><?php echo htmlspecialchars($course['credits']); ?></td>
                        <td><?php echo htmlspecialchars($course['instructor']); ?></td>
                        <td><?php echo $course['grade'] ? htmlspecialchars($course['grade']) : 'N/A'; ?></td>
                        <td><?php echo htmlspecialchars($course['enrollment_date']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="summary">
            <h3>Összesítés</h3>
            <p><strong>Összes Kurzus:</strong> <?php echo $total_courses; ?></p>
            <p><strong>Összes Kredit:</strong> <?php echo $total_credits; ?></p>
            <p><strong>Átlagos Kurzusjegy:</strong> <?php echo $total_courses > 0 ? number_format($grade_sum / $total_courses, 2) : 'N/A'; ?></p>
        </div>
    <?php else: ?>
        <p>Ez a hallgató még nem iratkozott be semmilyen kurzusra.</p>
    <?php endif; ?>

    <p><a href="students_stats.php">Vissza az összes hallgató statisztikájához</a></p>
</body>
</html>
