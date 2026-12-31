<?php
require_once __DIR__ . '/config.php';
$totals = cart_totals();
$base = preg_match('#/customer/#i', str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '')) ? '../' : '';
$cust = preg_match('#/customer/#i', str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '')) ? '' : 'customer/';
$pageTitle = $pageTitle ?? SITE_NAME;
$profile = $_SESSION['user_profile'] ?? [];
$avatarUrl = !empty($profile['avatar']) ? $base . ltrim($profile['avatar'], '/') : '';
$cms = get_cms_store();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= $base ?>assets/css/chicco-ui.css?v=<?= ASSET_VER ?>">
</head>
<body>
<div class="topbar-strip">
  <div class="topbar-inner">
    <span>Free shipping on orders over ₹1,499 • Kerala Textile &amp; Baby Demo</span>
    <span>Support: <?= htmlspecialchars($cms['footer']['phone'] ?? '+91 471 254 0000') ?> • Mon–Sat 09:30–18:30 IST</span>
  </div>
</div>
<header class="site-header">
  <div class="header-inner">
    <a class="brand-logo" href="<?= $cust ?>index.php">chicco</a>
    <form class="search-box" action="<?= $cust ?>index.php" method="get">
      <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Search Kasavu sarees, mundu, fabrics, sizes...">
      <button type="submit" aria-label="Search">🔍</button>
    </form>
    <div class="header-actions">
      <a href="<?= $cust ?>index.php#wishlist">♡ Wishlist (<?= count($_SESSION['wishlist']) ?>)</a>
      <a href="<?= $cust ?>account.php" class="account-pill">
        <?php if ($avatarUrl): ?>
          <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="Profile" class="nav-avatar">
        <?php else: ?>
          <span>👤</span>
        <?php endif; ?>
        <span>Account</span>
      </a>
      <a class="cart-pill" href="<?= $cust ?>cart.php">
        🛒 Cart <span class="cart-badge" data-cart-count><?= $totals['count'] ?></span>
      </a>
    </div>
  </div>
  <nav class="main-nav">
    <div class="nav-inner">
      <a href="<?= $cust ?>index.php">Storefront</a>
      <a href="<?= $cust ?>index.php?tab=promotii#catalog">Promotions</a>
      <a href="<?= $cust ?>index.php?tab=nou#catalog">New Arrivals</a>
      <a href="<?= $cust ?>product.php?id=p1">Product Detail</a>
      <a href="<?= $cust ?>cart.php">Cart</a>
      <a href="<?= $cust ?>checkout.php">Checkout</a>
      <a href="<?= $cust ?>account.php">Account</a>
    </div>
  </nav>
</header>
