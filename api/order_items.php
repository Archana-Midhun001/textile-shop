<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_login();
header('Content-Type: application/json; charset=utf-8');
$orderId = (int)($_GET['order_id'] ?? 0);
$uid = (int)$_SESSION['user_id'];
$isAdmin = (($_SESSION['role'] ?? '') === 'admin');

$oStmt = $pdo->prepare('SELECT id, user_id, status, grand_total FROM orders WHERE id = ?');
$oStmt->execute([$orderId]);
$order = $oStmt->fetch();
if (!$order || (!$isAdmin && (int)$order['user_id'] !== $uid)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Forbidden']);
    exit;
}

$iStmt = $pdo->prepare('
    SELECT oi.*, p.name, p.sku, v.color_name, v.size_label
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    JOIN product_variants v ON v.id = oi.variant_id
    WHERE oi.order_id = ?
');
$iStmt->execute([$orderId]);
echo json_encode(['ok' => true, 'order' => $order, 'items' => $iStmt->fetchAll()]);
