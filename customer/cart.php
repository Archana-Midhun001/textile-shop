<?php
require_once __DIR__ . '/../includes/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';
    $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_POST['id'] ?? ''));
    if ($act === 'inc' && isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]['qty']++;
    elseif ($act === 'dec' && isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty']--;
        if ($_SESSION['cart'][$id]['qty'] <= 0) unset($_SESSION['cart'][$id]);
    } elseif ($act === 'remove' && isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
    elseif ($act === 'coupon') $_SESSION['coupon'] = strtoupper(trim((string)($_POST['coupon_code'] ?? '')));
    header('Location: cart.php');
    exit;
}

$pageTitle = 'Shopping Cart — Chicco Textile Demo';
require_once __DIR__ . '/../includes/header.php';
$totals = cart_totals();
$catalog = get_catalog();
$recent = array_slice($catalog, 0, 4, true);
?>
<main class="page-wrap">
  <div class="breadcrumb"><a href="index.php">Home</a> / <span>Shopping Cart</span></div>
  <div class="two-col-layout">
    <section class="panel-card">
      <?php if (empty($totals['items'])): ?>
        <p>Your cart is empty. <a href="index.php" style="color:var(--brand-blue);font-weight:700;">Continue shopping</a></p>
      <?php else: ?>
        <table class="cart-table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Quantity</th>
              <th>Price</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($totals['items'] as $row): $p = $row['product']; ?>
              <tr>
                <td>
                  <div style="display:flex;gap:14px;align-items:center;">
                    <img class="cart-thumb" src="<?= htmlspecialchars($p['image']) ?>" alt="">
                    <div>
                      <a href="product.php?id=<?= urlencode($p['id']) ?>" style="font-weight:600;"><?= htmlspecialchars($p['title']) ?></a>
                      <div class="stock-label <?= $p['stock'] === 'in_stock' ? 'stock-in' : 'stock-low' ?>" style="text-align:left;margin:4px 0;">
                        <?= $p['stock'] === 'in_stock' ? '✓ In stock' : '! Limited stock' ?>
                      </div>
                      <div style="font-size:11.5px;color:var(--text-muted);">Variant: <?= htmlspecialchars($row['variant']) ?></div>
                    </div>
                  </div>
                </td>
                <td>
                  <form method="post" class="qty-box">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($p['id']) ?>">
                    <button type="submit" name="action" value="dec">−</button>
                    <input type="text" readonly value="<?= (int)$row['qty'] ?>">
                    <button type="submit" name="action" value="inc">+</button>
                  </form>
                </td>
                <td style="white-space:nowrap;text-align:right;">
                  <div style="font-weight:800;font-size:15px;"><?= format_price($row['line_total']) ?></div>
                  <?php if ($row['line_compare'] > $row['line_total']): ?>
                    <div class="price-old"><?= format_price($row['line_compare']) ?></div>
                    <div class="savings-note">You save: <?= format_price($row['line_compare'] - $row['line_total']) ?></div>
                  <?php endif; ?>
                  <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($p['id']) ?>">
                    <button type="submit" name="action" value="remove" style="border:0;background:none;color:var(--brand-red);cursor:pointer;font-size:13px;margin-top:4px;">✕</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>

    <aside class="sticky-summary" style="display:flex;flex-direction:column;gap:14px;">
      <div class="panel-card">
        <h3 style="margin:0 0 14px;font-size:17px;">Order Summary</h3>
        <div class="summary-row"><span>Products subtotal</span><strong><?= format_price($totals['subtotal']) ?></strong></div>
        <div class="summary-row"><span>Shipping</span><strong class="price-free"><?= $totals['shipping'] == 0 ? '₹0' : format_price($totals['shipping']) ?></strong></div>
        <?php if ($totals['coupon_discount'] > 0): ?>
          <div class="summary-row"><span>Coupon discount</span><strong class="savings-note">-<?= format_price($totals['coupon_discount']) ?></strong></div>
        <?php endif; ?>
        <div class="summary-total"><span>Total</span><span><?= format_price($totals['total']) ?></span></div>
        <a href="checkout.php" class="btn-blue-solid" style="display:block;text-align:center;">Proceed to Checkout</a>
      </div>

      <form method="post" class="panel-card">
        <input type="hidden" name="action" value="coupon">
        <label style="display:block;font-weight:600;font-size:13px;margin-bottom:8px;">Have a discount coupon? (try CHICCO10)</label>
        <div style="display:flex;gap:8px;">
          <input type="text" name="coupon_code" class="field-input" value="<?= htmlspecialchars((string)($_SESSION['coupon'] ?? '')) ?>" placeholder="Enter code">
          <button type="submit" class="btn-cart-outline" style="width:auto;border-radius:4px;padding:0 14px;">Apply</button>
        </div>
      </form>
    </aside>
  </div>

  <section class="section-band">
    <h3 style="margin:0 0 10px;font-size:13px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.04em;">Accepted Payment Methods</h3>
    <div class="payment-chips">
      <span class="pay-chip">CARD AVANTAJ</span>
      <span class="pay-chip">STAR CARD</span>
      <span class="pay-chip">BONUS CARD</span>
      <span class="pay-chip">BRD FINANCE</span>
      <span class="pay-chip">ALPHA BANK</span>
    </div>
  </section>

  <section class="section-band">
    <h2 style="margin:0 0 18px;font-size:20px;font-weight:500;">Recently Viewed</h2>
    <div class="products-grid-4">
      <?php foreach ($recent as $p): ?>
        <?php include __DIR__ . '/_product_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="trust-strip">
    <div class="trust-item"><div class="trust-icon">★</div><div><strong>Authorized Distributor</strong>Original textile &amp; baby range</div></div>
    <div class="trust-item"><div class="trust-icon">🛡</div><div><strong>Secure Ordering</strong>Fast checkout from home</div></div>
    <div class="trust-item"><div class="trust-icon">↻</div><div><strong>Click &amp; Collect</strong>Zero pickup fee in store</div></div>
    <div class="trust-item"><div class="trust-icon">💬</div><div><strong>Specialist Support</strong>Size &amp; fabric guidance</div></div>
  </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
