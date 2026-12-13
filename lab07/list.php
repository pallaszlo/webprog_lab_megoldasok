<?php
// Hallgatók listázása - MEGOLDÁS
require_once 'src/Database.php';
require_once 'helpers.php';

$pdo = Database::getConnection();
$students = $pdo->query(
    'SELECT id, name, major, gpa, enrollment_year FROM students ORDER BY name'
)->fetchAll();

$pageTitle = 'Hallgatók';
require 'partials/header.php';
?>
<p>Összesen: <?= count($students) ?> hallgató</p>

<table>
    <tr>
        <th>ID</th><th>Név</th><th>Szak</th><th>Átlag</th><th>Évfolyam</th><th>Műveletek</th>
    </tr>
    <?php foreach ($students as $s): ?>
    <tr>
        <td><?= (int) $s['id'] ?></td>
        <td><a href="student_courses.php?id=<?= (int) $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></a></td>
        <td><?= htmlspecialchars($s['major']) ?></td>
        <td><?= htmlspecialchars($s['gpa']) ?></td>
        <td><?= (int) $s['enrollment_year'] ?></td>
        <td>
            <a href="edit.php?id=<?= (int) $s['id'] ?>">Szerkesztés</a>
            <form class="inline" method="POST" action="delete.php"
                  onsubmit="return confirm('Biztosan törlöd?')">
                <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                <button type="submit">Törlés</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require 'partials/footer.php'; ?>
