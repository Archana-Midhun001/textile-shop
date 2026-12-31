<?php
require_once __DIR__ . '/store.php';
$base = strpos($_SERVER['PHP_SELF'], '/customer/') !== false ? '../' : '';
$cust = strpos($_SERVER['PHP_SELF'], '/customer/') !== false ? '' : 'customer/';
$cms = get_cms_store();
$footer = $cms['footer'] ?? [];
?>
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-col">
      <div class="brand-logo" style="display:inline-block;margin-bottom:10px;">chicco</div>
      <p><?= htmlspecialchars($footer['brand_note'] ?? 'Authentic Kerala handloom sarees and textiles.') ?></p>
    </div>
    <div class="footer-col">
      <h4>Shop</h4>
      <a href="<?= $cust ?>index.php">Storefront</a>
      <a href="<?= $cust ?>index.php?tab=promotii#catalog">Promotions</a>
      <a href="<?= $cust ?>index.php?tab=nou#catalog">New Arrivals</a>
      <a href="<?= $cust ?>cart.php">Shopping Cart</a>
    </div>
    <div class="footer-col">
      <h4>Customer Care</h4>
      <a href="<?= $cust ?>account.php">My Account &amp; Orders</a>
      <a href="<?= $cust ?>checkout.php">Checkout</a>
      <a href="<?= $cust ?>product.php?id=p1#reviews">Customer Reviews</a>
    </div>
    <div class="footer-col">
      <h4>Contact</h4>
      <div><?= htmlspecialchars($footer['address'] ?? 'Nalanchira, Thiruvananthapuram, Kerala') ?></div>
      <div><?= htmlspecialchars($footer['phone'] ?? '+91 471 254 0000') ?></div>
      <div><?= htmlspecialchars($footer['email'] ?? 'support@keralatextile.in') ?></div>
    </div>
  </div>
  <div class="footer-bottom">
    <?= htmlspecialchars($footer['copyright'] ?? '© 2026 Chicco Textile Demo • Kerala Handloom Direct') ?>
  </div>
</footer>
<script src="<?= $base ?>assets/js/chicco-ui.js?v=<?= ASSET_VER ?>"></script>
</body>
</html>
