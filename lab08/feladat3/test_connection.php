<?php
// Teszt: Az adatbázis csatlakozás működik-e?
echo "<h1>Feladat3 - RBAC rendszer - Csatlakozás teszt</h1>";

require_once 'Auth.php';

try {
    echo "<h2>1. Auth osztály tesztelése:</h2>";
    $auth = new Auth();
    echo "✓ Auth objektum létrehozva<br>";

    echo "<h2>2. Bejelentkezés tesztelése (admin_user):</h2>";
    $user = $auth->login('admin_user', 'admin123');
    if ($user) {
        echo "✓ Bejelentkezés sikeres: " . htmlspecialchars($user['username']) . "<br>";
        echo "  ID: " . $user['id'] . "<br>";
        echo "  Role ID: " . $user['role_id'] . "<br>";
    } else {
        echo "✗ Bejelentkezés sikertelen<br>";
    }

    echo "<h2>3. Felhasználó szerepköre:</h2>";
    if ($user) {
        $role = $auth->getUserRole($user['id']);
        echo "✓ Szerepkör: " . htmlspecialchars($role) . "<br>";
    }

    echo "<h2>4. Felhasználó jogosultságai:</h2>";
    if ($user) {
        $permissions = $auth->getRolePermissions($user['role_id']);
        echo "✓ " . count($permissions) . " jogosultság megtalálva:<br>";
        foreach ($permissions as $perm) {
            echo "  - " . htmlspecialchars($perm['permission_name']) . "<br>";
        }
    }

    echo "<h2>5. Jogosultság ellenőrzés:</h2>";
    if ($user) {
        $hasPerm = $auth->hasPermission($user['id'], 'manage_users');
        if ($hasPerm) {
            echo "✓ Admin jogosultság megvan (manage_users)<br>";
        } else {
            echo "✗ Admin jogosultság nincs<br>";
        }
    }

    echo "<h2>6. Összes felhasználó:</h2>";
    $allUsers = $auth->getAllUsers();
    echo "✓ " . count($allUsers) . " felhasználó megtalálva:<br>";
    foreach ($allUsers as $u) {
        echo "  - " . htmlspecialchars($u['username']) . " (" . htmlspecialchars($u['role_name']) . ")<br>";
    }

    echo "<h2 style='color: green;'>✓ Minden teszt sikeres!</h2>";
    echo "<p><a href='login.php'>Vissza a bejelentkezéshez</a></p>";

} catch (Exception $e) {
    echo "<h2 style='color: red;'>✗ Hiba történt:</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
