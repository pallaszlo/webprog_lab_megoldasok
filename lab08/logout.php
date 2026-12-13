<?php
// Kijelentkezés - MEGOLDÁS
session_start();

$_SESSION = [];          // az adatok törlése
session_destroy();       // a munkamenet megsemmisítése

header('Location: login.php');
exit;
