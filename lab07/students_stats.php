<?php
// Összes hallgató kurzus-statisztikával (LEFT JOIN + GROUP BY) - MEGOLDÁS
require_once 'src/Database.php';
require_once 'helpers.php';

$sql = '
    SELECT s.id, s.name, s.major,
           COUNT(e.id)                  AS course_count,
           COALESCE(SUM(c.credits), 0)  AS total_credits,
           ROUND(AVG(e.grade), 2)       AS avg_grade
    FROM students s
    LEFT JOIN enrollments e ON e.student_id = s.id
    LEFT JOIN courses c     ON c.id = e.course_id
    GROUP BY s.id
    ORDER BY s.name';

$rows = Database::getConnection()->query($sql)->fetchAll();

$pageTitle = 'Hallgatói statisztika';
require 'partials/header.php';
?>
<table>
    <tr><th>Név</th><th>Szak</th><th>Kurzusok</th><th>Kredit</th><th>Jegyek átlaga</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= htmlspecialchars($r['major']) ?></td>
        <td><?= (int) $r['course_count'] ?></td>
        <td><?= (int) $r['total_credits'] ?></td>
        <td><?= $r['avg_grade'] === null ? '-' : htmlspecialchars($r['avg_grade']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require 'partials/footer.php'; ?>
