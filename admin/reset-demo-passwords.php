<?php
require_once __DIR__ . '/../config/db.php';
$hash = password_hash('Password@123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email IN ('admin@textileshop.local', 'archana@textileshop.local')");
$stmt->execute([$hash]);
echo "Demo passwords updated to Password@123. You can now log in at /textile-shop/admin/login.php or /textile-shop/login.php (delete this file after testing).";
