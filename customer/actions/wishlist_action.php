<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

$isAjax = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'))
);

if (empty($_SESSION['user_id'])) {
    if ($isAjax) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'message' => 'Please log in to use wishlist.']);
        exit;
    }
    require_login();
}

verify_csrf();

$uid = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? 'toggle';
$pid = (int)($_POST['product_id'] ?? 0);
$vid = (int)($_POST['variant_id'] ?? 0) ?: null;

if ($pid <= 0) {
    if ($isAjax) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'message' => 'Invalid product.']);
        exit;
    }
    header('Location: /textile-shop/customer/wishlist.php');
    exit;
}

if ($action === 'remove') {
    $pdo->prepare('DELETE FROM wishlists WHERE user_id = ? AND product_id = ?')->execute([$uid, $pid]);
    $saved = false;
} else {
    $chk = $pdo->prepare('SELECT id FROM wishlists WHERE user_id = ? AND product_id = ?');
    $chk->execute([$uid, $pid]);
    if ($row = $chk->fetch()) {
        $pdo->prepare('DELETE FROM wishlists WHERE id = ?')->execute([(int)$row['id']]);
        $saved = false;
    } else {
        $pdo->prepare('INSERT INTO wishlists (user_id, product_id, variant_id) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE variant_id = VALUES(variant_id)')->execute([$uid, $pid, $vid]);
        $saved = true;
    }
}

$cntStmt = $pdo->prepare('SELECT COUNT(*) FROM wishlists WHERE user_id = ?');
$cntStmt->execute([$uid]);
$wishCount = (int)$cntStmt->fetchColumn();

if ($isAjax) {
    header('Content-Type: application/json');
    echo json_encode(['ok' => true, 'saved' => $saved, 'count' => $wishCount]);
    exit;
}

header('Location: /textile-shop/customer/wishlist.php');
exit;
