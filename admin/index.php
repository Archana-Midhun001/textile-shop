<?php
$pageHeading = 'Hi, Archana';
$pageTitle = 'Admin Dashboard — nxtbn Style';
require_once __DIR__ . '/_layout.php';

$totalSales = 0.0;
foreach ($orders as $o) {
    $totalSales += (float)($o['total'] ?? 0);
}
$orderTotalCount = count($orders);
$netSales = round($totalSales * 0.88, 2);
$variantCount = count($catalog) * 3;
$topProducts = array_slice($catalog, 0, 5, true);
?>
<div class="adm-kpi-grid">
  <div class="adm-card">
    <div class="adm-kpi-title">Total Sales</div>
    <div class="adm-kpi-row">
      <div>
        <div class="adm-kpi-val"><?= format_price($totalSales) ?></div>
        <div class="adm-kpi-delta delta-up">+4.8% from last week</div>
      </div>
      <div class="adm-kpi-icon">₹</div>
    </div>
  </div>
  <div class="adm-card">
    <div class="adm-kpi-title">Total Order</div>
    <div class="adm-kpi-row">
      <div>
        <div class="adm-kpi-val"><?= $orderTotalCount ?></div>
        <div class="adm-kpi-delta delta-up">+1.2% from last week</div>
      </div>
      <div class="adm-kpi-icon">🛒</div>
    </div>
  </div>
  <div class="adm-card">
    <div class="adm-kpi-title">Net Sales</div>
    <div class="adm-kpi-row">
      <div>
        <div class="adm-kpi-val"><?= format_price($netSales) ?></div>
        <div class="adm-kpi-delta delta-up">+2.4% from last week</div>
      </div>
      <div class="adm-kpi-icon">🏷</div>
    </div>
  </div>
  <div class="adm-card">
    <div class="adm-kpi-title">Total Variants</div>
    <div class="adm-kpi-row">
      <div>
        <div class="adm-kpi-val"><?= $variantCount ?></div>
        <div class="adm-kpi-delta delta-down">-1.0% from last week</div>
      </div>
      <div class="adm-kpi-icon">👁</div>
    </div>
  </div>
</div>

<div class="adm-mid-grid">
  <section class="adm-card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
      <strong>Total Order Overview</strong>
      <span style="font-size:12px;color:var(--adm-muted);">Last update: <?= date('M d, Y') ?></span>
    </div>
    <div class="adm-overview-inner">
      <div>
        <div class="adm-stat-green">
          <div style="font-size:11.5px;opacity:0.9;">Total orders</div>
          <div style="font-size:22px;font-weight:800;margin:4px 0;"><?= $orderTotalCount ?></div>
          <div style="font-size:11px;opacity:0.85;">Synced with checkout</div>
        </div>
        <div class="adm-stat-box">
          <div style="font-size:11.5px;color:var(--adm-muted);">Categories</div>
          <div style="font-size:18px;font-weight:800;"><?= count($categories) ?></div>
          <div style="font-size:11px;color:var(--adm-green);">With image upload</div>
        </div>
        <div class="adm-stat-box">
          <div style="font-size:11.5px;color:var(--adm-muted);">Reviews</div>
          <div style="font-size:18px;font-weight:800;"><?= count($reviews) ?></div>
          <div style="font-size:11px;color:var(--adm-green);">Reply ready</div>
        </div>
      </div>
      <div style="border:1px solid var(--adm-border);border-radius:10px;padding:16px;display:flex;flex-direction:column;justify-content:space-between;">
        <div>
          <div style="font-weight:700;margin-bottom:6px;">Recent Orders</div>
          <table class="adm-table">
            <thead><tr><th>Ref</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach (array_slice(array_reverse($orders), 0, 4) as $o): ?>
                <tr>
                  <td><a href="orders.php" style="font-weight:700;color:var(--adm-green);"><?= htmlspecialchars($o['ref']) ?></a></td>
                  <td><?= htmlspecialchars($o['customer'] ?? 'Customer') ?></td>
                  <td><?= format_price((float)($o['total'] ?? 0)) ?></td>
                  <td><?= htmlspecialchars($o['status'] ?? 'Confirmed') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <a href="orders.php" class="adm-btn-outline" style="align-self:flex-start;margin-top:10px;">Manage All Orders →</a>
      </div>
    </div>
  </section>

  <section class="adm-card">
    <div style="display:flex;justify-content:space-between;align-items:center;">
      <strong>Stock Unit</strong>
      <span style="font-size:12px;color:var(--adm-muted);">Month</span>
    </div>
    <div class="adm-donut-wrap">
      <div class="adm-donut"></div>
      <div class="adm-legend">
        <span><i style="background:var(--adm-green);"></i>50% Handloom</span>
        <span><i style="background:var(--adm-amber);"></i>20% Store</span>
        <span><i style="background:var(--adm-red);"></i>30% Stock</span>
      </div>
    </div>
  </section>
</div>

<section class="adm-card">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
    <strong>Most Selling Products</strong>
    <a href="products.php" class="adm-btn-green">+ Manage Products</a>
  </div>
  <div class="adm-products-row">
    <?php foreach ($topProducts as $p): ?>
      <div class="adm-prod-tile">
        <img src="<?= htmlspecialchars(media_url((string)$p['image'], '../')) ?>" alt="">
        <div style="font-size:12.5px;font-weight:600;margin-bottom:4px;"><?= htmlspecialchars($p['title']) ?></div>
        <div style="display:flex;justify-content:space-between;font-size:12px;">
          <strong style="color:var(--adm-green);"><?= format_price((float)$p['price']) ?></strong>
          <span style="color:var(--adm-muted);"><?= (int)($p['reviews'] ?? 12) ?> sold</span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require_once __DIR__ . '/_layout_end.php'; ?>
