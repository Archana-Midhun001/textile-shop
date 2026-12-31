<?php
require_once __DIR__ . '/../includes/purchase_reviews.php';
$cardRev = get_product_reviews_summary((string)$p['id'], (int)($p['reviews'] ?? 0));
$cardCount = (int)$cardRev['count'];
$cardAvg = (float)$cardRev['avg_rating'];
$filledStars = (int)round($cardAvg);
$filledStars = max(0, min(5, $filledStars));
$starGlyphs = str_repeat('★', $filledStars) . str_repeat('☆', 5 - $filledStars);

$qvPayload = json_encode([
    'id' => $p['id'],
    'title' => $p['title'],
    'desc' => $p['short_desc'],
    'image' => $p['image'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
<article class="product-card" data-tab="<?= htmlspecialchars($p['tab']) ?>" data-variant="<?= htmlspecialchars($p['sizes'][0] ?? 'Standard') ?>">
  <div class="badge-stack">
    <?php if (!empty($p['badge_pct'])): ?>
      <span class="pill-pct"><?= htmlspecialchars($p['badge_pct']) ?></span>
    <?php endif; ?>
    <?php if (!empty($p['badge_promo'])): ?>
      <span class="pill-promo"><?= htmlspecialchars($p['badge_promo']) ?></span>
    <?php endif; ?>
  </div>

  <div class="card-tools">
    <button type="button" class="tool-btn <?= in_array($p['id'], $_SESSION['wishlist'] ?? [], true) ? 'active' : '' ?>" data-wishlist="<?= htmlspecialchars($p['id']) ?>" title="Wishlist">♡</button>
    <button type="button" class="tool-btn" data-quickview='<?= htmlspecialchars((string)$qvPayload, ENT_QUOTES, 'UTF-8') ?>' title="Quick View">👁</button>
  </div>

  <a class="card-img-wrap" href="product.php?id=<?= urlencode($p['id']) ?>">
    <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>">
  </a>

  <?php if (!empty($p['swatches'])): ?>
    <div class="swatch-row">
      <?php foreach ($p['swatches'] as $idx => $sw): ?>
        <button type="button" class="swatch-pill <?= $idx === 0 ? 'active' : '' ?>" data-img="<?= htmlspecialchars($sw['img']) ?>" data-label="<?= htmlspecialchars($sw['label']) ?>">
          <?php if (!empty($sw['thumb'])): ?>
            <img src="../assets/images/<?= htmlspecialchars($sw['thumb']) ?>" alt="">
          <?php else: ?>
            <?= htmlspecialchars($sw['label']) ?>
          <?php endif; ?>
        </button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="stars-row" title="<?= number_format($cardAvg, 1) ?> out of 5">
    <?= $starGlyphs ?>
    <span style="color:var(--text-dark);font-weight:700;font-size:11.5px;margin-left:3px;"><?= number_format($cardAvg, 1) ?></span>
    <span style="color:var(--text-muted);font-size:11.5px;">(<?= $cardCount ?>)</span>
  </div>

  <a class="card-title" href="product.php?id=<?= urlencode($p['id']) ?>"><?= htmlspecialchars($p['title']) ?></a>

  <div class="stock-label <?= $p['stock'] === 'in_stock' ? 'stock-in' : 'stock-low' ?>">
    <?= $p['stock'] === 'in_stock' ? '✓ In stock' : '! Limited stock' ?>
  </div>

  <div class="price-block">
    <?php if ($p['compare_price'] > $p['price']): ?>
      <span class="price-old"><?= format_price((float)$p['compare_price']) ?></span>
    <?php endif; ?>
    <span class="price-now"><?= format_price((float)$p['price']) ?></span>
  </div>

  <button type="button" class="btn-cart-outline" data-add-cart="<?= htmlspecialchars($p['id']) ?>">🛒 Add to cart</button>
</article>
