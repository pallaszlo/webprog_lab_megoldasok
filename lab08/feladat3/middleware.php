<?php
function requirePermission($permission) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    $auth = new Auth();

    if (!$auth->hasPermission($_SESSION['user_id'], $permission)) {
        http_response_code(403);
        die("403 Forbidden - You don't have permission to access this page.");
    }
}
?>
