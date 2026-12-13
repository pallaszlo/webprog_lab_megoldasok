<?php
// Új hallgató felvitele - MEGOLDÁS
require_once 'src/Database.php';
require_once 'helpers.php';

$errors = [];
$name = $major = $gpa = $year = '';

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
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO students (name, major, gpa, enrollment_year)
             VALUES (:name, :major, :gpa, :year)'
        );
        $stmt->execute([
            ':name'  => $name,
            ':major' => $major,
            ':gpa'   => $gpa,
            ':year'  => $year,
        ]);

        header('Location: list.php');
        exit;
    }
}

$pageTitle = 'Új hallgató';
require 'partials/header.php';
?>
<?php foreach ($errors as $err): ?>
    <p class="error"><?= htmlspecialchars($err) ?></p>
<?php endforeach; ?>

<form method="POST">
    <div class="field">
        <label>Név:<br><input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required></label>
    </div>
    <div class="field">
        <label>Szak:<br>
        <select name="major" required>
            <option value="">-- válassz --</option>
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
