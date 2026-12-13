<?php
// Keresés és szűrés - MEGOLDÁS
require_once 'src/Database.php';
require_once 'helpers.php';

$name   = trim($_GET['name'] ?? '');
$major  = $_GET['major'] ?? '';
$minGpa = trim($_GET['min_gpa'] ?? '');
$year   = trim($_GET['year'] ?? '');

// A feltételeket csak a kitöltött mezőkből építjük fel
$where  = [];
$params = [];

if ($name !== '') {
    $where[] = 'name LIKE :name';
    $params[':name'] = '%' . $name . '%';
}
if ($major !== '') {
    $where[] = 'major = :major';
    $params[':major'] = $major;
}
if ($minGpa !== '' && is_numeric($minGpa)) {
    $where[] = 'gpa >= :min_gpa';
    $params[':min_gpa'] = $minGpa;
}
if ($year !== '' && ctype_digit($year)) {
    $where[] = 'enrollment_year = :year';
    $params[':year'] = $year;
}

$sql = 'SELECT id, name, major, gpa, enrollment_year FROM students';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY name';

$stmt = Database::getConnection()->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$pageTitle = 'Keresés';
require 'partials/header.php';
?>
<form method="GET">
    <div class="field">
        <label>Név (részlet): <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"></label>
    </div>
    <div class="field">
        <label>Szak:
        <select name="major">
            <option value="">-- mind --</option>
            <?php foreach (MAJORS as $m): ?>
                <option value="<?= htmlspecialchars($m) ?>" <?= $major === $m ? 'selected' : '' ?>><?= htmlspecialchars($m) ?></option>
            <?php endforeach; ?>
        </select></label>
    </div>
    <div class="field">
        <label>Minimum átlag: <input type="number" name="min_gpa" step="0.01" min="1" max="10" value="<?= htmlspecialchars($minGpa) ?>"></label>
    </div>
    <div class="field">
        <label>Évfolyam: <input type="number" name="year" value="<?= htmlspecialchars($year) ?>"></label>
    </div>
    <button type="submit">Keresés</button>
</form>

<p>Találatok: <?= count($students) ?></p>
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
<?php require 'partials/footer.php'; ?>
