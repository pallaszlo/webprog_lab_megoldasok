<?php
// Feladat 8: Űrlapellenőrzés

$errors = [];
$form_data = [
    'name' => '',
    'email' => '',
    'website' => '',
    'comment' => '',
    'gender' => ''
];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // Name validáció
    if (empty($_POST['name'])) {
        $errors['name'] = "A név megadása kötelező!";
    } elseif (strlen($_POST["name"]) < 4) {
        $errors['name'] = "A név hossza minimum 4 karakter!";
    } else {
        $form_data['name'] = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
    }

    // Email validáció
    if (empty($_POST['email'])) {
        $errors['email'] = "Az e-mail megadása kötelező!";
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Érvénytelen e-mail formátum!";
    } else {
        $form_data['email'] = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
    }

    // Website validáció (opcionális)
    if (!empty($_POST['website'])) {
        if (!filter_var($_POST['website'], FILTER_VALIDATE_URL)) {
            $errors['website'] = "Érvénytelen URL!";
        } else {
            $form_data['website'] = htmlspecialchars($_POST['website'], ENT_QUOTES, 'UTF-8');
        }
    }

    // Comment (opcionális)
    if (!empty($_POST['comment'])) {
        $form_data['comment'] = htmlspecialchars($_POST['comment'], ENT_QUOTES, 'UTF-8');
    }

    // Gender validáció
    if (empty($_POST['gender'])) {
        $errors['gender'] = "A nem megadása kötelező!";
    } else {
        $form_data['gender'] = htmlspecialchars($_POST['gender'], ENT_QUOTES, 'UTF-8');
    }

    // Ha nincs hiba, kiírjuk az adatokat
    if (empty($errors)) {
        echo "<h3 style='color:green;'>Sikeres validáció!</h3>";
        echo "<p><strong>Név:</strong> " . $form_data['name'] . "</p>";
        echo "<p><strong>E-mail:</strong> " . $form_data['email'] . "</p>";
        if (!empty($form_data['website'])) {
            echo "<p><strong>Website:</strong> " . $form_data['website'] . "</p>";
        }
        if (!empty($form_data['comment'])) {
            echo "<p><strong>Megjegyzés:</strong> " . nl2br($form_data['comment']) . "</p>";
        }
        echo "<p><strong>Nem:</strong> " . $form_data['gender'] . "</p>";
        echo "<hr>";
    } else {
        echo "<h3 style='color:red;'>Validációs hibák:</h3>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li style='color:red;'>$error</li>";
        }
        echo "</ul>";
        echo "<hr>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Űrlapellenőrzés</title>
    <meta charset="utf-8">
    <style>
        .error {
            color: red;
        }
    </style>
</head>
<body>
<h2>Űrlapellenőrzés</h2>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
    <p>
        Name: <input type="text" name="name" value="<?php echo $form_data['name']; ?>">
        <span class="error">*</span>
    </p>

    <p>
        E-mail: <input type="text" name="email" value="<?php echo $form_data['email']; ?>">
        <span class="error">*</span>
    </p>

    <p>
        Website: <input type="text" name="website" value="<?php echo $form_data['website']; ?>">
    </p>

    <p>
        Comment: <textarea name="comment" rows="5" cols="40"><?php echo $form_data['comment']; ?></textarea>
    </p>

    <p>
        Gender:
        <input type="radio" name="gender"
               value="female" <?php echo ($form_data['gender'] == 'female') ? 'checked' : ''; ?>> Female
        <input type="radio" name="gender" value="male" <?php echo ($form_data['gender'] == 'male') ? 'checked' : ''; ?>>
        Male
        <span class="error">*</span>
    </p>

    <p>
        <input type="submit" name="submit" value="Submit">
    </p>
</form>
</body>
</html>
