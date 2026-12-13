<?php
// Közös segéd (kész, nem kell módosítani)

/**
 * Védett oldalak elejére: elindítja a munkamenetet, és ha nincs bejelentkezve a felhasználó,
 * átirányít a login.php-ra. Visszaadja a bejelentkezett felhasználó azonosítóját.
 */
function requireLogin(): int
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
    return (int) $_SESSION['user_id'];
}
