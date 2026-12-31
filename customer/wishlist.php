<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_login();

$uid = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare('
    SELECT w.id, w.variant_id, p.id AS product_id, p.name, p.sku, p.image_path, p.base_price, p.discount_pct,
           (SELECT v.id FROM product_variants v WHERE v.product_id = p.id ORDER BY v.id ASC LIMIT 1) AS default_variant_id
    FROM wishlists w
    JOIN products p ON p.id = w.product_id
    WHERE w.user_id = ?
    ORDER BY w.id DESC
');
$stmt->execute([$uid]);
$items = $stmt->fetchAll();

$cStmt = $pdo->prepare('SELECT COALESCE(SUM(qty), 0) FROM cart_items WHERE user_id = ?');
$cStmt->execute([$uid]);
$cartCount = (int)$cStmt->fetchColumn();
?>
<!doctype html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="utf-8">
  <title>Wishlist — Textile Shop</title>
  <link rel="stylesheet" href="/textile-shop/assets/css/style.css?v=22">
</head>
<body>
<?php $customerActive = 'wishlist'; require __DIR__ . '/_header.php'; ?>
<main class="shop-container">
  <h1>Wishlist</h1>
  <?php if (!$items): ?>
    <div class="orders-list">
      <p>Your wishlist is empty. <a href="/textile-shop/customer/index.php">Browse fabrics</a>.</p>
    </div>
  <?php else: ?>
    <div class="wishlist-grid">
      <?php foreach ($items as $it):
        $raw = (float)$it['base_price'];
        $pct = max(0, min(95, (int)$it['discount_pct']));
        $finalPrice = round($raw * (1 - $pct / 100), 2);
        $vid = (int)($it['variant_id'] ?: $it['default_variant_id'] ?: 0);
      ?>
        <article class="product-card">
          <a class="product-thumb" href="/textile-shop/customer/product.php?id=<?= (int)$it['product_id'] ?>">
            <img src="/textile-shop/<?= e($it['image_path']) ?>" alt="<?= e($it['name']) ?>">
          </a>
          <div class="card-body">
            <small style="color:var(--text-muted);"><?= e($it['sku']) ?></small>
            <h2 class="card-title"><a href="/textile-shop/customer/product.php?id=<?= (int)$it['product_id'] ?>"><?= e($it['name']) ?></a></h2>
            <div class="price-row">
              <strong class="price-final">₹<?= number_format($finalPrice, 2) ?></strong>
              <?php if ($pct > 0): ?><del class="price-old">₹<?= number_format($raw, 2) ?></del><?php endif; ?>
            </div>
            <div class="card-actions" style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.5rem;">
              <?php if ($vid > 0): ?>
                <form method="post" action="/textile-shop/customer/actions/cart_action.php">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="add">
                  <input type="hidden" name="product_id" value="<?= (int)$it['product_id'] ?>">
                  <input type="hidden" name="variant_id" value="<?= $vid ?>">
                  <input type="hidden" name="qty" value="1">
                  <button type="submit" class="btn-primary">Add to Cart</button>
                </form>
              <?php endif; ?>
              <form method="post" action="/textile-shop/customer/actions/wishlist_action.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="product_id" value="<?= (int)$it['product_id'] ?>">
                <button type="submit" class="btn-secondary">Remove</button>
              </form>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
</body>
</html>
