<?php
function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: /textile-shop/login.php');
        exit;
    }
}

function require_admin(): void {
    if (empty($_SESSION['user_id']) || (($_SESSION['role'] ?? '') !== 'admin')) {
        header('Location: /textile-shop/admin/login.php');
        exit;
    }
}
