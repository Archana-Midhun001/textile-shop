<?php
require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json; charset=utf-8');

$raw = json_decode(file_get_contents('php://input'), true) ?: [];
$action = $raw['action'] ?? ($_POST['action'] ?? '');
$id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($raw['id'] ?? ($_POST['id'] ?? '')));
$catalog = get_catalog();

if ($action === 'add' && isset($catalog[$id])) {
    $qty = max(1, (int)($raw['qty'] ?? 1));
    $variant = trim((string)($raw['variant'] ?? ($catalog[$id]['sizes'][0] ?? 'Standard')));
    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = ['id' => $id, 'qty' => 0, 'variant' => $variant];
    }
    $_SESSION['cart'][$id]['qty'] += $qty;
    $_SESSION['cart'][$id]['variant'] = $variant;
} elseif ($action === 'set_qty' && isset($_SESSION['cart'][$id])) {
    $qty = (int)($raw['qty'] ?? 1);
    if ($qty <= 0) unset($_SESSION['cart'][$id]);
    else $_SESSION['cart'][$id]['qty'] = $qty;
} elseif ($action === 'remove' && isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
} elseif ($action === 'coupon') {
    $_SESSION['coupon'] = strtoupper(trim((string)($raw['code'] ?? ($_POST['coupon_code'] ?? ''))));
} elseif ($action === 'wishlist' && $id !== '') {
    $idx = array_search($id, $_SESSION['wishlist'], true);
    if ($idx === false) {
        $_SESSION['wishlist'][] = $id;
        echo json_encode(['ok' => true, 'wishlisted' => true]);
        exit;
    } else {
        array_splice($_SESSION['wishlist'], $idx, 1);
        echo json_encode(['ok' => true, 'wishlisted' => false]);
        exit;
    }
}

$totals = cart_totals();
echo json_encode([
    'ok' => true,
    'cart_count' => $totals['count'],
    'subtotal' => $totals['subtotal'],
    'total' => $totals['total'],
]);
