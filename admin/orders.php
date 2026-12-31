<?php
$pageHeading = 'Orders';
$pageTitle = 'Orders — Admin';
require_once __DIR__ . '/_layout.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    $ref = (string)($_POST['ref'] ?? '');
    $status = (string)($_POST['status'] ?? 'Confirmed');
    foreach ($orders as &$o) {
        if (($o['ref'] ?? '') === $ref) $o['status'] = $status;
    }
    unset($o);
    store_write('orders', $orders);
    $msg = 'Order status updated.';
}
?>
<?php if ($msg): ?><div class="adm-alert-ok"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<section class="adm-card">
  <table class="adm-table">
    <thead><tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach (array_reverse($orders) as $o): ?>
        <tr>
          <td><strong><?= htmlspecialchars($o['ref']) ?></strong><br><small style="color:var(--adm-muted);"><?= htmlspecialchars($o['date'] ?? '') ?></small></td>
          <td><strong><?= htmlspecialchars($o['customer'] ?? 'Customer') ?></strong><br><small><?= htmlspecialchars($o['phone'] ?? '') ?></small></td>
          <td><?php foreach (($o['items'] ?? []) as $it): ?><div><?= htmlspecialchars($it['title']) ?> ×<?= (int)$it['qty'] ?></div><?php endforeach; ?></td>
          <td><strong><?= format_price((float)($o['total'] ?? 0)) ?></strong></td>
          <td>
            <form method="post" style="display:flex;gap:6px;">
              <input type="hidden" name="action" value="update_status">
              <input type="hidden" name="ref" value="<?= htmlspecialchars($o['ref']) ?>">
              <select name="status" class="adm-select" style="width:auto;">
                <?php foreach (['Confirmed','Packed','Shipped','Delivered'] as $st): ?>
                  <option value="<?= $st ?>" <?= ($o['status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
              </select>
              <button class="adm-btn-green" type="submit">Save</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php require_once __DIR__ . '/_layout_end.php'; ?>
