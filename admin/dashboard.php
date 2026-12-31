<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$range = $_GET['range'] ?? 'all';
$sort = $_GET['sort'] ?? 'sales';
$searchQ = trim($_GET['q'] ?? '');

$kpiRow = $pdo->query("
    SELECT
        COALESCE(SUM(CASE WHEN status <> 'cancelled' THEN grand_total ELSE 0 END), 0) AS total_sales,
        COUNT(*) AS total_orders,
        COALESCE(SUM(CASE WHEN status <> 'cancelled' THEN (grand_total - shipping_fee) ELSE 0 END), 0) AS net_sales,
        COALESCE(AVG(CASE WHEN status <> 'cancelled' THEN grand_total END), 0) AS avg_order
    FROM orders
")->fetch();

$totalVariants = (int)$pdo->query("SELECT COUNT(*) FROM product_variants")->fetchColumn();
$totalStockUnits = (int)$pdo->query("SELECT COALESCE(SUM(stock_qty), 0) FROM product_variants")->fetchColumn();
$totalSoldUnits = (int)$pdo->query("
    SELECT COALESCE(SUM(oi.qty), 0)
    FROM order_items oi
    JOIN orders o ON o.id = oi.order_id
    WHERE o.status <> 'cancelled'
")->fetchColumn();
$lastOrderDate = (string)($pdo->query("SELECT DATE_FORMAT(MAX(created_at), '%M %d, %Y') FROM orders")->fetchColumn() ?: 'No orders yet');

$salesSeries = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%b %d') AS lbl,
           COALESCE(SUM(CASE WHEN status <> 'cancelled' THEN grand_total ELSE 0 END), 0) AS rev
    FROM orders
    GROUP BY DATE(created_at), lbl
    ORDER BY DATE(created_at) ASC
    LIMIT 12
")->fetchAll();
if (!$salesSeries) {
    $salesSeries = [['lbl' => 'Today', 'rev' => 0]];
}

$orderBySql = $sort === 'price' ? 'p.base_price DESC' : 'units_sold DESC, p.id ASC';
$sqlTop = "
    SELECT p.id, p.name, p.sku, p.base_price, p.discount_pct, p.image_path,
           COALESCE(SUM(CASE WHEN o.status IS NULL OR o.status <> 'cancelled' THEN oi.qty ELSE 0 END), 0) AS units_sold
    FROM products p
    LEFT JOIN order_items oi ON oi.product_id = p.id
    LEFT JOIN orders o ON o.id = oi.order_id
";
$paramsTop = [];
if ($searchQ !== '') {
    $sqlTop .= " WHERE p.name LIKE ? OR p.sku LIKE ?";
    $like = '%' . $searchQ . '%';
    $paramsTop[] = $like;
    $paramsTop[] = $like;
}
$sqlTop .= " GROUP BY p.id ORDER BY {$orderBySql} LIMIT 6";
$stTop = $pdo->prepare($sqlTop);
$stTop->execute($paramsTop);
$topProducts = $stTop->fetchAll();
$maxSold = max(1, (int)($topProducts[0]['units_sold'] ?? 1));

$activePage = 'dashboard';
?>
<!doctype html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="utf-8">
  <title>Dashboard — nxtbn Admin</title>
  <link rel="stylesheet" href="/textile-shop/assets/css/style.css?v=22">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body class="admin-nxtbn">
<div class="admin-shell">
  <?php require __DIR__ . '/_sidebar.php'; ?>
  <div class="admin-main-wrap">
    <header class="admin-topbar">
      <div class="admin-topbar-left">
        <button type="button" class="sidebar-toggle-btn" onclick="toggleAdminSidebar()">☰</button>
        <div>
          <div style="font-size:1.25rem;font-weight:800;line-height:1.1;">Hi, <?= e(explode(' ', $adminName)[0]) ?></div>
        </div>
      </div>
      <form method="get" class="admin-search">
        <input type="text" name="q" value="<?= e($searchQ) ?>" placeholder="Search products, SKU...">
        <input type="hidden" name="sort" value="<?= e($sort) ?>">
        <button type="submit" class="btn-admin-green" style="padding:0.32rem 0.72rem;">Search</button>
      </form>
      <div class="admin-profile">
        <div class="admin-avatar"><?= e($initials) ?></div>
        <div>
          <div style="font-weight:700;"><?= e($adminName) ?></div>
          <div style="font-size:0.74rem;color:#6b7280;">Store Admin</div>
        </div>
      </div>
    </header>

    <main class="admin-content">
      <!-- Row 1: 4 KPI Cards -->
      <section class="kpi-grid-4">
        <div class="kpi-card">
          <div class="kpi-title">Total Sales</div>
          <div class="kpi-bottom">
            <div>
              <div class="kpi-value">₹<?= number_format((float)$kpiRow['total_sales'], 2) ?></div>
              <div class="kpi-delta-pos">Live orders revenue</div>
            </div>
            <div class="kpi-icon-circle">₹</div>
          </div>
        </div>
        <div class="kpi-card">
          <div class="kpi-title">Total Order</div>
          <div class="kpi-bottom">
            <div>
              <div class="kpi-value"><?= (int)$kpiRow['total_orders'] ?></div>
              <div class="kpi-delta-pos">All statuses</div>
            </div>
            <div class="kpi-icon-circle">🛒</div>
          </div>
        </div>
        <div class="kpi-card">
          <div class="kpi-title">Net Sales</div>
          <div class="kpi-bottom">
            <div>
              <div class="kpi-value">₹<?= number_format((float)$kpiRow['net_sales'], 2) ?></div>
              <div class="kpi-delta-pos">Excl. shipping</div>
            </div>
            <div class="kpi-icon-circle">🏷</div>
          </div>
        </div>
        <div class="kpi-card">
          <div class="kpi-title">Total Variant</div>
          <div class="kpi-bottom">
            <div>
              <div class="kpi-value"><?= $totalVariants ?></div>
              <div class="kpi-delta-neg"><?= $totalStockUnits ?> units in stock</div>
            </div>
            <div class="kpi-icon-circle">◈</div>
          </div>
        </div>
      </section>

      <!-- Row 2: Total Order Overview + Stock Unit Donut -->
      <section class="overview-split">
        <div class="white-card">
          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;">
            <strong style="font-size:1.05rem;">Total Order Overview</strong>
            <div style="font-size:0.8rem;color:#6b7280;">Last update: <strong><?= e($lastOrderDate) ?></strong></div>
          </div>
          <div class="overview-inner">
            <div style="display:flex;flex-direction:column;gap:0.65rem;">
              <div class="stat-highlight-green">
                <span style="font-size:0.78rem;opacity:0.9;">Total orders</span>
                <strong style="font-size:1.55rem;"><?= (int)$kpiRow['total_orders'] ?></strong>
                <span style="font-size:0.75rem;opacity:0.9;">Last order: <?= e($lastOrderDate) ?></span>
              </div>
              <div class="stat-mini-card">
                <div style="font-size:0.76rem;color:#6b7280;">Lifetime spent</div>
                <strong style="font-size:1.25rem;">₹<?= number_format((float)$kpiRow['total_sales'], 2) ?></strong>
              </div>
              <div class="stat-mini-card">
                <div style="font-size:0.76rem;color:#6b7280;">Average orders</div>
                <strong style="font-size:1.25rem;">₹<?= number_format((float)$kpiRow['avg_order'], 2) ?></strong>
              </div>
            </div>
            <div style="border:1px solid var(--admin-border);border-radius:12px;padding:0.9rem;">
              <div style="font-weight:700;margin-bottom:0.4rem;">Statistics</div>
              <canvas id="orderStatsChart" height="175"></canvas>
            </div>
          </div>
        </div>

        <div class="white-card" style="display:flex;flex-direction:column;justify-content:space-between;">
          <div style="display:flex;justify-content:space-between;align-items:center;">
            <strong style="font-size:1.05rem;">Stock Unit</strong>
            <span style="font-size:0.82rem;color:#6b7280;">Live DB</span>
          </div>
          <div style="max-width:265px;margin:0.5rem auto;">
            <canvas id="stockDonutChart"></canvas>
          </div>
          <div style="display:flex;justify-content:center;gap:1rem;font-size:0.78rem;color:#4b5563;flex-wrap:wrap;">
            <span>● Sold: <strong><?= $totalSoldUnits ?></strong></span>
            <span>● In Stock: <strong><?= $totalStockUnits ?></strong></span>
            <span>● Variants: <strong><?= $totalVariants ?></strong></span>
          </div>
        </div>
      </section>

      <!-- Row 3: Most Selling Product -->
      <section class="white-card">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;">
          <strong style="font-size:1.05rem;">Most Selling Product</strong>
          <div class="inline-form">
            <form method="get" class="inline-form">
              <input type="hidden" name="q" value="<?= e($searchQ) ?>">
              <label style="font-size:0.82rem;color:#6b7280;">Sort by:
                <select name="sort" onchange="this.form.submit()" style="width:auto;padding:0.35rem 0.6rem;">
                  <option value="sales" <?= $sort === 'sales' ? 'selected' : '' ?>>Most sales</option>
                  <option value="price" <?= $sort === 'price' ? 'selected' : '' ?>>Highest price</option>
                </select>
              </label>
            </form>
            <a href="/textile-shop/admin/products.php" class="btn-admin-green">+ Add products</a>
          </div>
        </div>
        <div class="selling-grid">
          <?php foreach ($topProducts as $tp):
            $pctBar = min(100, (int)round(((int)$tp['units_sold'] / $maxSold) * 100));
            $pctDisc = max(0, min(95, (int)$tp['discount_pct']));
            $price = round((float)$tp['base_price'] * (1 - $pctDisc / 100), 2);
          ?>
            <a href="/textile-shop/admin/products.php?edit=<?= (int)$tp['id'] ?>" class="selling-card" style="text-decoration:none;color:inherit;">
              <div class="selling-thumb">
                <img src="/textile-shop/<?= e($tp['image_path']) ?>" alt="<?= e($tp['name']) ?>">
              </div>
              <div style="font-weight:700;font-size:0.88rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($tp['name']) ?></div>
              <div style="display:flex;justify-content:space-between;font-size:0.8rem;">
                <span style="color:var(--admin-green);font-weight:700;">₹<?= number_format($price, 2) ?></span>
                <span style="color:#6b7280;"><?= (int)$tp['units_sold'] ?> sales</span>
              </div>
              <div class="selling-bar-track"><div class="selling-bar-fill" style="width:<?= $pctBar ?>%;"></div></div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    </main>
  </div>
</div>
<script>
new Chart(document.getElementById('orderStatsChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode(array_column($salesSeries, 'lbl')) ?>,
    datasets: [{
      label: 'Revenue (₹)',
      data: <?= json_encode(array_map(fn($r) => (float)$r['rev'], $salesSeries)) ?>,
      borderColor: '#2d7a00',
      backgroundColor: 'rgba(45, 122, 0, 0.14)',
      fill: true,
      tension: 0.35,
      pointRadius: 4,
      pointBackgroundColor: '#2d7a00'
    }]
  },
  options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('stockDonutChart'), {
  type: 'doughnut',
  data: {
    labels: ['Sold Units', 'Stock Units', 'Variants'],
    datasets: [{
      data: [<?= $totalSoldUnits ?>, <?= $totalStockUnits ?>, <?= $totalVariants ?>],
      backgroundColor: ['#2d7a00', '#facc15', '#ef4444'],
      borderWidth: 0
    }]
  },
  options: { cutout: '62%', plugins: { legend: { display: false } } }
});
</script>
</body>
</html>
