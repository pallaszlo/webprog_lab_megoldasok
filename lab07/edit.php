<?php
// Hallgató módosítása - MEGOLDÁS
require_once 'src/Database.php';
require_once 'helpers.php';

$pdo = Database::getConnection();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

$stmt = $pdo->prepare('SELECT id, name, major, gpa, enrollment_year FROM students WHERE id = :id');
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();           // nincs találat -> false

if (!$student) {
    http_response_code(404);
    exit('Nincs ilyen hallgató.');
}

$errors = [];
$name  = $student['name'];
$major = $student['major'];
$gpa   = $student['gpa'];
$year  = $student['enrollment_year'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $major = $_POST['major'] ?? '';
    $gpa   = trim($_POST['gpa'] ?? '');
    $year  = trim($_POST['enrollment_year'] ?? '');

    // Ellenőrzés (kész)
    if ($name === '') {
        $errors[] = 'A név megadása kötelező.';
    }
    if (!in_array($major, MAJORS, true)) {
        $errors[] = 'Válassz szakot.';
    }
    if (filter_var($gpa, FILTER_VALIDATE_FLOAT) === false || $gpa < 1 || $gpa > 10) {
        $errors[] = 'Az átlag 1 és 10 közötti szám legyen.';
    }
    if (filter_var($year, FILTER_VALIDATE_INT) === false || $year < 2000 || $year > (int) date('Y')) {
        $errors[] = 'Az évfolyam érvénytelen.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE students
             SET name = :name, major = :major, gpa = :gpa, enrollment_year = :year
             WHERE id = :id'
        );
        $stmt->execute([
            ':name'  => $name,
            ':major' => $major,
            ':gpa'   => $gpa,
            ':year'  => $year,
            ':id'    => $id,
        ]);

        header('Location: list.php');
        exit;
    }
}

$pageTitle = 'Hallgató szerkesztése';
require 'partials/header.php';
?>
<?php foreach ($errors as $err): ?>
    <p class="error"><?= htmlspecialchars($err) ?></p>
<?php endforeach; ?>

<form method="POST">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <div class="field">
        <label>Név:<br><input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required></label>
    </div>
    <div class="field">
        <label>Szak:<br>
        <select name="major" required>
            <?php foreach (MAJORS as $m): ?>
                <option value="<?= htmlspecialchars($m) ?>" <?= $major === $m ? 'selected' : '' ?>><?= htmlspecialchars($m) ?></option>
            <?php endforeach; ?>
        </select></label>
    </div>
    <div class="field">
        <label>Átlag (1-10):<br>
        <input type="number" name="gpa" step="0.01" min="1" max="10" value="<?= htmlspecialchars($gpa) ?>" required></label>
    </div>
    <div class="field">
        <label>Beiratkozás éve:<br>
        <input type="number" name="enrollment_year" min="2000" max="<?= date('Y') ?>" value="<?= htmlspecialchars($year) ?>" required></label>
    </div>
    <button type="submit">Mentés</button>
</form>
<?php require 'partials/footer.php'; ?>
