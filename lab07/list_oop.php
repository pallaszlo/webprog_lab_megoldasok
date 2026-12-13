<?php
// Hallgatók listája a Student osztállyal - MEGOLDÁS
require_once 'src/Database.php';
require_once 'src/Student.php';
require_once 'helpers.php';

$studentModel = new Student(Database::getConnection());
$students     = $studentModel->getAll();
$perMajor     = $studentModel->countByMajor();

$pageTitle = 'Hallgatók (OOP)';
require 'partials/header.php';
?>
<table>
    <tr><th>Név</th><th>Szak</th><th>Átlag</th><th>Évfolyam</th></tr>
    <?php foreach ($students as $s): ?>
    <tr>
        <td><?= htmlspecialchars($s['name']) ?></td>
        <td><?= htmlspecialchars($s['major']) ?></td>
        <td><?= htmlspecialchars($s['gpa']) ?></td>
        <td><?= (int) $s['enrollment_year'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Hallgatók száma szakonként</h2>
<ul>
    <?php foreach ($perMajor as $row): ?>
        <li><?= htmlspecialchars($row['major']) ?>: <?= (int) $row['db'] ?></li>
    <?php endforeach; ?>
</ul>
<?php require 'partials/footer.php'; ?>
