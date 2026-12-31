<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/view.php';

$__settings = store_settings();
$__active = $customerActive ?? '';
$__uid = !empty($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;

if (!isset($__cartCount)) {
    $__cartCount = 0;
    if ($__uid > 0) {
        $cStmt = $pdo->prepare('SELECT COALESCE(SUM(qty), 0) FROM cart_items WHERE user_id = ?');
        $cStmt->execute([$__uid]);
        $__cartCount = (int)$cStmt->fetchColumn();
    }
}

if (!isset($__wishCount)) {
    $__wishCount = 0;
    if ($__uid > 0) {
        $wStmt = $pdo->prepare('SELECT COUNT(*) FROM wishlists WHERE user_id = ?');
        $wStmt->execute([$__uid]);
        $__wishCount = (int)$wStmt->fetchColumn();
    }
}

$__navCategories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY id ASC')->fetchAll();
$__q = trim((string)($_GET['q'] ?? ''));
$__catSlug = trim((string)($_GET['category'] ?? ''));
$__tab = (string)($_GET['tab'] ?? '');
?>
<div class="top-strip">
  <span>Free courier on orders above ₹<?= number_format((float)$__settings['free_shipping_threshold'], 0) ?> · Click &amp; Collect in <?= e((string)$__settings['pickup_location']) ?></span>
  <span>Support: <?= e((string)$__settings['support_phone']) ?></span>
</div>
<header class="shop-header">
  <div class="header-main">
    <a class="brand" href="/textile-shop/customer/index.php"><?= e(strtoupper((string)$__settings['store_name'])) ?></a>
    <form class="search-box" method="get" action="/textile-shop/customer/index.php">
      <input type="text" name="q" value="<?= e($__q) ?>" placeholder="Search sarees, cotton, linen, SKU...">
      <button type="submit">Search</button>
    </form>
    <div class="header-actions">
      <a href="/textile-shop/customer/index.php" <?= $__active === 'catalog' ? 'style="color:var(--brand-blue);"' : '' ?>>Catalog</a>
      <a href="/textile-shop/customer/wishlist.php" <?= $__active === 'wishlist' ? 'style="color:var(--brand-blue);"' : '' ?>>Wishlist (<span id="wishlistCount"><?= $__wishCount ?></span>)</a>
      <a href="/textile-shop/customer/cart.php" <?= $__active === 'cart' ? 'style="color:var(--brand-blue);"' : '' ?>>Cart (<?= $__cartCount ?>)</a>
      <a href="/textile-shop/customer/checkout.php" <?= $__active === 'checkout' ? 'style="color:var(--brand-blue);"' : '' ?>>Checkout</a>
      <a href="/textile-shop/customer/orders.php" <?= $__active === 'orders' ? 'style="color:var(--brand-blue);"' : '' ?>>Orders</a>
      <?php if ($__uid > 0): ?>
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
          <a href="/textile-shop/admin/dashboard.php">Admin</a>
        <?php endif; ?>
        <a href="/textile-shop/logout.php">Logout</a>
      <?php else: ?>
        <a href="/textile-shop/login.php">Login</a>
        <a href="/textile-shop/register.php">Register</a>
        <a href="/textile-shop/admin/login.php">Admin</a>
      <?php endif; ?>
    </div>
  </div>
  <nav class="nav-bar">
    <div class="nav-inner">
      <a href="/textile-shop/customer/index.php" <?= ($__active === 'catalog' && $__catSlug === '' && $__tab === '') ? 'aria-current="page"' : '' ?>>All Fabrics</a>
      <?php foreach ($__navCategories as $cat): ?>
        <a href="/textile-shop/customer/index.php?category=<?= e((string)$cat['slug']) ?>" <?= ($__active === 'catalog' && $__catSlug === $cat['slug']) ? 'aria-current="page"' : '' ?>><?= e((string)$cat['name']) ?></a>
      <?php endforeach; ?>
      <a href="/textile-shop/customer/index.php?tab=promo" <?= ($__active === 'catalog' && $__tab === 'promo') ? 'aria-current="page"' : '' ?>>Promotions</a>
      <a href="/textile-shop/customer/index.php?tab=new" <?= ($__active === 'catalog' && $__tab === 'new') ? 'aria-current="page"' : '' ?>>New Arrivals</a>
      <a href="/textile-shop/customer/wishlist.php" <?= $__active === 'wishlist' ? 'aria-current="page"' : '' ?>>Wishlist</a>
      <a href="/textile-shop/customer/cart.php" <?= $__active === 'cart' ? 'aria-current="page"' : '' ?>>Cart</a>
      <a href="/textile-shop/customer/checkout.php" <?= $__active === 'checkout' ? 'aria-current="page"' : '' ?>>Checkout</a>
      <a href="/textile-shop/customer/orders.php" <?= $__active === 'orders' ? 'aria-current="page"' : '' ?>>Orders</a>
    </div>
  </nav>
</header>
