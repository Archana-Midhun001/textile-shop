<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');
$vid = (int)($_GET['variant_id'] ?? 0);
$qty = max(1, (int)($_GET['qty'] ?? 1));
$stmt = $pdo->prepare('SELECT id, product_id, color_name, size_label, stock_qty FROM product_variants WHERE id = ?');
$stmt->execute([$vid]);
$v = $stmt->fetch();
if (!$v) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'Variant not found']);
    exit;
}
echo json_encode([
    'ok' => true,
    'variant' => $v,
    'available' => ((int)$v['stock_qty'] >= $qty),
]);
