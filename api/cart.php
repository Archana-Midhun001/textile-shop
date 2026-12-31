<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_login();
header('Content-Type: application/json; charset=utf-8');
$uid = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare('
    SELECT c.id, c.product_id, c.variant_id, c.qty, p.name, p.base_price, p.discount_pct, v.price_override
    FROM cart_items c
    JOIN products p ON p.id = c.product_id
    JOIN product_variants v ON v.id = c.variant_id
    WHERE c.user_id = ?
');
$stmt->execute([$uid]);
echo json_encode(['ok' => true, 'items' => $stmt->fetchAll()]);
