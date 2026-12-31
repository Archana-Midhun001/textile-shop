<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_login();

$uid = (int)$_SESSION['user_id'];
$flash = '';
$error = '';

$cancelReasons = [
    'changed_mind' => 'Changed my mind / ordered by mistake',
    'found_better_price' => 'Found a better price or fabric deal',
    'delivery_too_slow' => 'Delivery timeline is too slow',
    'wrong_variant' => 'Selected wrong color, length, or size',
    'other' => 'Other reason',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel_order') {
    verify_csrf();
    $orderId = (int)($_POST['order_id'] ?? 0);
    $reasonKey = trim($_POST['cancel_reason'] ?? '');
    $customNote = trim($_POST['cancel_note'] ?? '');

    try {
        if (!array_key_exists($reasonKey, $cancelReasons)) {
            throw new RuntimeException('Please select a cancellation reason.');
        }
        if ($reasonKey === 'other' && $customNote === '') {
            throw new RuntimeException('Please enter a brief cancellation note when choosing Other.');
        }

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT id, status, notes FROM orders WHERE id = ? AND user_id = ? FOR UPDATE');
        $stmt->execute([$orderId, $uid]);
        $order = $stmt->fetch();
        if (!$order) {
            throw new RuntimeException('Order not found.');
        }
        if (!in_array($order['status'], ['pending', 'confirmed'], true)) {
            throw new RuntimeException('Only pending or confirmed orders can be cancelled.');
        }

        $itemsStmt = $pdo->prepare('SELECT variant_id, qty FROM order_items WHERE order_id = ?');
        $itemsStmt->execute([$orderId]);
        $restoreStmt = $pdo->prepare('UPDATE product_variants SET stock_qty = stock_qty + ? WHERE id = ?');
        foreach ($itemsStmt->fetchAll() as $item) {
            $restoreStmt->execute([(int)$item['qty'], (int)$item['variant_id']]);
        }

        $reasonLabel = $cancelReasons[$reasonKey];
        $cancelSummary = 'Cancel Reason: ' . $reasonLabel . ($customNote !== '' ? ' — ' . $customNote : '');
        $updatedNotes = trim((string)($order['notes'] ?? ''));
        $updatedNotes = $updatedNotes === '' ? $cancelSummary : ($updatedNotes . ' | ' . $cancelSummary);

        $pdo->prepare("UPDATE orders SET status = 'cancelled', notes = ? WHERE id = ?")
            ->execute([$updatedNotes, $orderId]);
        $pdo->commit();
        $flash = "Order #{$orderId} has been cancelled ({$reasonLabel}) and stock restored.";
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = $e->getMessage();
    }
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$uid]);
$orders = $stmt->fetchAll();
$placed = (int)($_GET['placed'] ?? 0);
?>
<!doctype html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="utf-8">
  <title>My Orders — Textile Shop</title>
  <link rel="stylesheet" href="/textile-shop/assets/css/style.css?v=22">
</head>
<body>
<?php $customerActive = 'orders'; require __DIR__ . '/_header.php'; ?>
<main class="shop-container">
  <h1>My Orders</h1>
  <?php if ($placed > 0): ?><div class="alert alert-success">Order #<?= $placed ?> placed successfully.</div><?php endif; ?>
  <?php if ($flash): ?><div class="alert alert-success"><?= e($flash) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <div class="orders-list">
    <div class="table-wrap"><table>
      <thead><tr><th>Order #</th><th>Customer</th><th>Shipping</th><th>Payment</th><th>Total</th><th>Status</th><th>Cancel Order</th></tr></thead>
      <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td>#<?= (int)$o['id'] ?></td>
          <td><?= e($o['customer_name']) ?></td>
          <td><?= e($o['shipping_method']) ?></td>
          <td><?= e($o['payment_method']) ?></td>
          <td>₹<?= number_format((float)$o['grand_total'], 2) ?></td>
          <td><span class="badge status-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
          <td>
            <?php if (in_array($o['status'], ['pending', 'confirmed'], true)): ?>
              <form method="post" class="inline-form" onsubmit="return validateCancelForm(this);">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="cancel_order">
                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                <select name="cancel_reason" required onchange="toggleCancelNote(this)" style="min-width:185px;">
                  <option value="">Select reason...</option>
                  <?php foreach ($cancelReasons as $k => $label): ?>
                    <option value="<?= e($k) ?>"><?= e($label) ?></option>
                  <?php endforeach; ?>
                </select>
                <input type="text" name="cancel_note" placeholder="Optional note" style="width:150px;display:none;">
                <button type="submit" class="btn-danger">Cancel</button>
              </form>
            <?php else: ?>
              <span style="color:var(--text-muted);font-size:0.82rem;">—</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
</main>
<script>
function toggleCancelNote(selectEl) {
  const noteInput = selectEl.parentElement.querySelector('input[name="cancel_note"]');
  if (!noteInput) return;
  if (selectEl.value === 'other') {
    noteInput.style.display = 'inline-block';
    noteInput.required = true;
    noteInput.placeholder = 'Enter reason...';
  } else {
    noteInput.style.display = selectEl.value ? 'inline-block' : 'none';
    noteInput.required = false;
    noteInput.placeholder = 'Optional note';
  }
}
function validateCancelForm(form) {
  const sel = form.querySelector('select[name="cancel_reason"]');
  const note = form.querySelector('input[name="cancel_note"]');
  if (!sel.value) {
    alert('Please select a cancellation reason.');
    return false;
  }
  if (sel.value === 'other' && !note.value.trim()) {
    alert('Please enter a cancellation note for Other.');
    note.focus();
    return false;
  }
  return confirm('Cancel this order and restore stock?');
}
</script>
</body>
</html>
