<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_login();
verify_csrf();

$uid = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? 'add';
$pid = (int)($_POST['product_id'] ?? 0);
$vid = (int)($_POST['variant_id'] ?? 0);
$qty = max(1, (int)($_POST['qty'] ?? 1));

if ($action === 'buy_now' && $pid > 0 && $vid > 0) {
    $_SESSION['buy_now'] = ['product_id' => $pid, 'variant_id' => $vid, 'qty' => $qty];
    header('Location: /textile-shop/customer/checkout.php?mode=buy_now');
    exit;
}

if ($action === 'remove') {
    $cartId = (int)($_POST['cart_id'] ?? 0);
    $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND user_id = ?')->execute([$cartId, $uid]);
    header('Location: /textile-shop/customer/cart.php');
    exit;
}

if ($action === 'update_qty') {
    $cartId = (int)($_POST['cart_id'] ?? 0);
    if ($qty <= 0) {
        $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND user_id = ?')->execute([$cartId, $uid]);
    } else {
        $pdo->prepare('UPDATE cart_items SET qty = ? WHERE id = ? AND user_id = ?')->execute([$qty, $cartId, $uid]);
    }
    header('Location: /textile-shop/customer/cart.php');
    exit;
}

if ($pid > 0 && $vid > 0) {
    $stmt = $pdo->prepare('
        INSERT INTO cart_items (user_id, product_id, variant_id, qty)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE qty = qty + VALUES(qty)
    ');
    $stmt->execute([$uid, $pid, $vid, $qty]);
}
header('Location: /textile-shop/customer/cart.php');
exit;
