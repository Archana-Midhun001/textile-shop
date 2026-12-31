<?php
require_once __DIR__ . '/../includes/config.php';
$totals = cart_totals();
$orderPlaced = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderPlaced = [
        'ref' => 'TX-' . strtoupper(substr(md5((string)microtime(true)), 0, 8)),
        'name' => trim(($_POST['first_name'] ?? '') . ' ' . ($_POST['last_name'] ?? '')),
        'phone' => trim($_POST['phone'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'delivery' => $_POST['delivery'] ?? 'courier',
        'payment' => $_POST['payment'] ?? 'transfer',
        'total' => $totals['total'],
    ];
    $orderItems = [];
    foreach ($totals['items'] as $row) {
        $orderItems[] = [
            'title' => $row['product']['title'],
            'qty' => (int)$row['qty'],
            'price' => (float)$row['product']['price'],
        ];
    }
    $newOrderEntry = [
        'ref' => $orderPlaced['ref'],
        'date' => date('Y-m-d'),
        'status' => 'Confirmed',
        'delivery' => $orderPlaced['delivery'] === 'pickup' ? 'Store pickup' : 'Rapid courier delivery',
        'payment' => strtoupper($orderPlaced['payment']),
        'customer' => $orderPlaced['name'] ?: 'Customer',
        'email' => $orderPlaced['email'],
        'phone' => $orderPlaced['phone'],
        'address' => $orderPlaced['address'],
        'total' => (float)$orderPlaced['total'],
        'items' => $orderItems,
    ];
    $allOrders = get_orders_store();
    $allOrders[] = $newOrderEntry;
    store_write('orders', $allOrders);
    $_SESSION['orders'] = $allOrders;
    $_SESSION['cart'] = [];
    $_SESSION['coupon'] = null;
}

$pageTitle = 'Checkout — Chicco Textile Demo';
require_once __DIR__ . '/../includes/header.php';
?>
<main class="page-wrap">
  <div class="breadcrumb"><a href="index.php">Home</a> / <a href="cart.php">Cart</a> / <span>Checkout</span></div>

  <?php if ($orderPlaced): ?>
    <div class="panel-card" style="max-width:640px;margin:24px auto;">
      <h2 style="margin:0 0 8px;color:var(--stock-green);">Order Confirmed — <?= htmlspecialchars($orderPlaced['ref']) ?></h2>
      <p style="color:var(--text-muted);">Thank you, <?= htmlspecialchars($orderPlaced['name'] ?: 'Customer') ?>. Your demo order has been recorded.</p>
      <a href="index.php" class="btn-blue-solid" style="display:inline-block;width:auto;margin-top:12px;">Back to Storefront</a>
    </div>
  <?php else: ?>
    <form method="post" class="two-col-layout">
      <div>
        <div class="step-heading"><span class="step-ring">1</span><span>Contact &amp; Billing Details</span></div>
        <div class="panel-card">
          <div style="display:flex;gap:20px;margin-bottom:16px;font-size:13.5px;">
            <label><input type="checkbox" name="invoice_type" value="individual" checked> Individual</label>
            <label><input type="checkbox" name="invoice_type" value="company"> Company</label>
          </div>
          <div class="form-grid-2">
            <input class="field-input" type="text" name="first_name" placeholder="* First name" required>
            <input class="field-input" type="text" name="last_name" placeholder="* Last name" required>
            <input class="field-input" type="email" name="email" placeholder="* Email" required>
            <input class="field-input" type="tel" name="phone" placeholder="* Phone" required>
            <select class="field-input" name="region"><option>Select county / state</option><option>Bucharest</option><option>Cluj</option><option>Kerala</option></select>
            <select class="field-input" name="city"><option>Select city</option><option>Sector 1</option><option>Cluj-Napoca</option><option>Thiruvananthapuram</option></select>
          </div>
          <input class="field-input" type="text" name="address" placeholder="* Full street address" style="margin-bottom:12px;" required>
          <textarea class="field-textarea" name="notes" rows="4" placeholder="Delivery notes"></textarea>
        </div>

        <div class="step-heading"><span class="step-ring">2</span><span>Choose Delivery Method</span></div>
        <div class="choice-grid-2">
          <label class="choice-tile selected">
            <span><input type="radio" name="delivery" value="courier" checked> Rapid courier delivery</span>
            <span class="price-free">₹0</span>
          </label>
          <label class="choice-tile">
            <span><input type="radio" name="delivery" value="pickup"> Store pickup (Click &amp; Collect)</span>
            <span class="price-free">₹0</span>
          </label>
        </div>

        <div class="step-heading"><span class="step-ring">3</span><span>Choose Payment Method</span></div>
        <div class="choice-grid-2">
          <label class="choice-tile">
            <span><input type="radio" name="payment" value="cod"> Cash on delivery</span>
          </label>
          <label class="choice-tile selected">
            <span><input type="radio" name="payment" value="transfer" checked> Bank transfer</span>
          </label>
          <label class="choice-tile" style="grid-column:1/-1;">
            <span><input type="radio" name="payment" value="card"> Visa / Mastercard or up to 6 interest-free installments</span>
          </label>
        </div>

        <div style="margin-top:20px;">
          <label style="display:flex;align-items:center;gap:8px;font-size:13px;margin-bottom:14px;">
            <input type="checkbox" required> I accept the Terms &amp; Conditions
          </label>
          <button type="submit" class="btn-blue-solid" style="width:auto;padding:13px 34px;border-radius:999px;">Complete Order</button>
        </div>
      </div>

      <aside class="panel-card sticky-summary">
        <h3 style="margin:0 0 14px;font-size:16px;">Order Summary</h3>
        <?php foreach ($totals['items'] as $row): $p = $row['product']; ?>
          <div style="display:flex;gap:10px;align-items:center;padding:8px 0;border-bottom:1px solid var(--border-light);font-size:12.5px;">
            <img src="<?= htmlspecialchars($p['image']) ?>" alt="" style="width:42px;height:42px;object-fit:contain;">
            <div style="flex:1;"><?= htmlspecialchars($p['title']) ?> <span style="color:var(--text-muted);">×<?= (int)$row['qty'] ?></span></div>
            <strong><?= format_price($row['line_total']) ?></strong>
          </div>
        <?php endforeach; ?>
        <div class="summary-row" style="margin-top:12px;"><span>Products total</span><strong><?= format_price($totals['subtotal']) ?></strong></div>
        <div class="summary-row"><span>Discount</span><strong class="savings-note">-<?= format_price($totals['savings'] + $totals['coupon_discount']) ?></strong></div>
        <div class="summary-row"><span>Shipping</span><strong class="price-free">₹0</strong></div>
        <div class="summary-total"><span>Total to pay</span><span><?= format_price($totals['total']) ?></span></div>
      </aside>
    </form>
  <?php endif; ?>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
