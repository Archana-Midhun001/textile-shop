<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_login();
header('Content-Type: application/json; charset=utf-8');
$uid = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare('
    SELECT w.id, w.product_id, w.variant_id, p.name, p.image_path, p.base_price, p.discount_pct
    FROM wishlists w JOIN products p ON p.id = w.product_id WHERE w.user_id = ? ORDER BY w.id DESC
');
$stmt->execute([$uid]);
echo json_encode(['ok' => true, 'items' => $stmt->fetchAll()]);
