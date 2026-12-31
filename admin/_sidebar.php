<?php
$activePage = $activePage ?? 'dashboard';
$pendingOrdersBadge = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('pending','confirmed')")->fetchColumn();
$totalProductsBadge = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCategoriesBadge = (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalUsersBadge = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$adminName = $_SESSION['user_name'] ?? 'Archana Ajith';
$initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $adminName), 0, 2) ?: 'AA');
?>
<div class="sidebar-backdrop" id="adminSidebarBackdrop" onclick="toggleAdminSidebar(false)"></div>
<aside class="admin-sidebar" id="adminSidebar">
  <div class="sidebar-brand">
    <div>
      <div class="sidebar-brand-title">nxtbn</div>
      <div class="sidebar-brand-sub">Textile Shop Admin</div>
    </div>
    <button type="button" class="btn-secondary" style="padding:0.25rem 0.55rem;" onclick="toggleAdminSidebar(false)" aria-label="Close menu">✕</button>
  </div>

  <div class="sidebar-section-label">Menu</div>
  <nav class="sidebar-nav">
    <a class="sidebar-link <?= $activePage === 'dashboard' ? 'is-active' : '' ?>" href="/textile-shop/admin/dashboard.php">
      <span>Dashboard</span>
    </a>
    <a class="sidebar-link <?= $activePage === 'orders' ? 'is-active' : '' ?>" href="/textile-shop/admin/orders.php">
      <span>Orders</span>
      <span class="sidebar-badge"><?= $pendingOrdersBadge ?></span>
    </a>
    <a class="sidebar-link <?= $activePage === 'products' ? 'is-active' : '' ?>" href="/textile-shop/admin/products.php">
      <span>Products</span>
      <span style="font-size:0.75rem;color:#6b7280;"><?= $totalProductsBadge ?></span>
    </a>
    <a class="sidebar-link <?= $activePage === 'categories' ? 'is-active' : '' ?>" href="/textile-shop/admin/categories.php">
      <span>Category</span>
      <span style="font-size:0.75rem;color:#6b7280;"><?= $totalCategoriesBadge ?></span>
    </a>
    <a class="sidebar-link <?= $activePage === 'customers' ? 'is-active' : '' ?>" href="/textile-shop/admin/customers.php">
      <span>Customers &amp; Users</span>
      <span style="font-size:0.75rem;color:#6b7280;"><?= $totalUsersBadge ?></span>
    </a>
    <a class="sidebar-link <?= $activePage === 'discounts' ? 'is-active' : '' ?>" href="/textile-shop/admin/discounts.php">
      <span>Discount &amp; Coupons</span>
    </a>
    <a class="sidebar-link" href="/textile-shop/customer/index.php">
      <span>Storefront</span>
    </a>
  </nav>

  <div class="sidebar-footer">
    <a class="sidebar-link <?= $activePage === 'settings' ? 'is-active' : '' ?>" href="/textile-shop/admin/settings.php">
      <span>Settings</span>
    </a>
    <a class="sidebar-link" href="/textile-shop/logout.php">
      <span>Logout</span>
    </a>
  </div>

    <div class="admin-nav-group">
      <div class="admin-nav-label">Utilities &amp; Store</div>
      <a class="admin-nav-link" href="/textile-shop/customer/index.php"><span>🛍</span><span>Storefront</span></a>
      <a class="admin-nav-link" href="/textile-shop/admin/reset-demo-passwords.php"><span>🔑</span><span>Reset Passwords</span></a>
      <a class="admin-nav-link" href="/textile-shop/logout.php"><span>🚪</span><span>Logout</span></a>
    </div>

  </aside>
<script>
function toggleAdminSidebar(forceState) {
  const sb = document.getElementById('adminSidebar');
  const bd = document.getElementById('adminSidebarBackdrop');
  if (!sb || !bd) return;
  const next = typeof forceState === 'boolean' ? forceState : !sb.classList.contains('is-open');
  sb.classList.toggle('is-open', next);
  bd.classList.toggle('is-open', next);
}
</script>
