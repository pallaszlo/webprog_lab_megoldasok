<?php
// Egy hallgató kurzusai (INNER JOIN) - MEGOLDÁS
require_once 'src/Database.php';
require_once 'helpers.php';

$pdo = Database::getConnection();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$stmt = $pdo->prepare('SELECT id, name, major, gpa FROM students WHERE id = :id');
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(404);
    exit('Nincs ilyen hallgató.');
}

$stmt = $pdo->prepare(
    'SELECT c.course_name, c.credits, c.instructor, e.grade, e.enrollment_date
     FROM enrollments e
     INNER JOIN courses c ON e.course_id = c.id
     WHERE e.student_id = :id
     ORDER BY e.enrollment_date DESC'
);
$stmt->execute([':id' => $id]);
$courses = $stmt->fetchAll();

// Összesítés (kész)
$totalCredits = array_sum(array_column($courses, 'credits'));
$grades = array_filter(array_column($courses, 'grade'), fn($g) => $g !== null);
$avgGrade = $grades ? round(array_sum($grades) / count($grades), 2) : null;

$pageTitle = $student['name'] . ' kurzusai';
require 'partials/header.php';
?>
<p>Szak: <?= htmlspecialchars($student['major']) ?> | Átlag: <?= htmlspecialchars($student['gpa']) ?></p>

<?php if (!$courses): ?>
    <p>Ez a hallgató még nem vett fel kurzust.</p>
<?php else: ?>
<table>
    <tr><th>Kurzus</th><th>Kredit</th><th>Oktató</th><th>Jegy</th><th>Felvétel</th></tr>
    <?php foreach ($courses as $c): ?>
    <tr>
        <td><?= htmlspecialchars($c['course_name']) ?></td>
        <td><?= (int) $c['credits'] ?></td>
        <td><?= htmlspecialchars($c['instructor']) ?></td>
        <td><?= $c['grade'] === null ? '-' : (int) $c['grade'] ?></td>
        <td><?= htmlspecialchars($c['enrollment_date']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<p>Kurzusok: <?= count($courses) ?> | Kredit összesen: <?= $totalCredits ?> |
   Jegyek átlaga: <?= $avgGrade === null ? '-' : $avgGrade ?></p>
<?php endif; ?>
<p><a href="list.php">Vissza</a></p>
<?php require 'partials/footer.php'; ?>
