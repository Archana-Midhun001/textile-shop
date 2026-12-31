<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (p.name LIKE ? OR p.sku LIKE ?)';
    $params[] = "%{$q}%";
    $params[] = "%{$q}%";
}
$sql .= ' ORDER BY p.id ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
echo json_encode(['ok' => true, 'products' => $stmt->fetchAll()]);
