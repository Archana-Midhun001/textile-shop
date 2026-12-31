<?php
require_once __DIR__ . '/../includes/config.php';

$orders = get_orders_store();
$categories = get_categories_store();
$reviews = get_reviews_store();
$catalog = get_catalog();
$orderCount = count($orders);
$currentPage = basename($_SERVER['PHP_SELF']);
$pageHeading = $pageHeading ?? 'Dashboard';
$pageTitle = $pageTitle ?? ($pageHeading . ' — Admin');

function adm_nav_link(string $file, string $icon, string $label, string $current, ?int $badge = null): string {
    $active = $current === $file ? 'active' : '';
    $badgeHtml = $badge !== null ? '<span class="adm-badge">' . (int)$badge . '</span>' : '';
    return '<a class="adm-nav-item ' . $active . '" href="' . htmlspecialchars($file) . '">'
         . '<span class="adm-nav-left"><span>' . $icon . '</span><span>' . htmlspecialchars($label) . '</span></span>'
         . $badgeHtml . '</a>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="../assets/css/admin-nxtbn.css?v=<?= ASSET_VER ?>">
</head>
<body class="adm-body">
<div class="adm-shell">
  <aside class="adm-sidebar" id="admSidebar">
    <div class="adm-sidebar-top">
      <div class="adm-brand-row">
        <a class="adm-brand" href="index.php">
          <span>nxtbn</span>
          <small>Kerala Textile Admin</small>
        </a>
        <button type="button" class="adm-collapse-btn" id="admCloseSidebar" aria-label="Close menu">‹</button>
      </div>
      <div class="adm-menu-label">MENU</div>
      <nav class="adm-nav">
        <?= adm_nav_link('index.php', '🏠', 'Dashboard', $currentPage) ?>
        <?= adm_nav_link('orders.php', '🛒', 'Orders', $currentPage, $orderCount) ?>
        <?= adm_nav_link('products.php', '👜', 'Products', $currentPage) ?>
        <?= adm_nav_link('categories.php', '📊', 'Category', $currentPage) ?>
        <?= adm_nav_link('cms.php', '🎨', 'Theme & CMS', $currentPage) ?>
        <?= adm_nav_link('reviews.php', '💬', 'Reviews', $currentPage, count($reviews)) ?>
        <?= adm_nav_link('customers.php', '👥', 'Customers', $currentPage) ?>
        <?= adm_nav_link('discounts.php', '🏷️', 'Discount', $currentPage) ?>
      </nav>
    </div>
    <div class="adm-sidebar-bottom">
      <nav class="adm-nav">
        <?= adm_nav_link('settings.php', '⚙️', 'Settings', $currentPage) ?>
        <a class="adm-nav-item" href="../customer/index.php">
          <span class="adm-nav-left"><span>↗</span><span>View Storefront</span></span>
        </a>
      </nav>
    </div>
  </aside>

  <div class="adm-main">
    <header class="adm-topbar">
      <div class="adm-topbar-left">
        <button type="button" class="adm-mobile-btn" id="admOpenSidebar">☰</button>
        <h1 class="adm-greeting"><?= htmlspecialchars($pageHeading) ?></h1>
      </div>
      <div class="adm-topbar-right">
        <form class="adm-search" action="products.php" method="get">
          <span>🔍</span>
          <input type="text" name="q" placeholder="Search...">
        </form>
        <a class="adm-icon-btn" href="reviews.php" title="Reviews">✉<span class="adm-dot"></span></a>
        <a class="adm-icon-btn" href="orders.php" title="Orders">🔔<span class="adm-dot"></span></a>
        <div class="adm-profile">
          <div class="adm-avatar">AA</div>
          <div>
            <strong>Archana Ajith</strong>
            <span>Store Admin</span>
          </div>
        </div>
      </div>
    </header>
    <main class="adm-content">
