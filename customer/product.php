<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/purchase_reviews.php';

$catalog = get_catalog();
$id = $_GET['id'] ?? 'p1';
$p = $catalog[$id] ?? reset($catalog);
$pid = (string)$p['id'];

if (handle_purchases_review_post($catalog)) {
    header('Location: product.php?id=' . urlencode($pid) . '#reviews');
    exit;
}

$reviewSummary = get_product_reviews_summary($pid, (int)($p['reviews'] ?? 0));
$productReviews = $reviewSummary['reviews'];
$liveReviewCount = $reviewSummary['count'];
$avgRating = $reviewSummary['avg_rating'];

$related = array_slice(array_filter($catalog, fn($item) => $item['id'] !== $p['id']), 0, 5, true);

$pageTitle = $p['title'] . ' — Chicco Textile Demo';
require_once __DIR__ . '/../includes/header.php';
?>
<main class="page-wrap">
  <div class="breadcrumb"><a href="index.php">Home</a> / <a href="index.php#catalog">Catalog</a> / <span><?= htmlspecialchars($p['title']) ?></span></div>

  <section class="pdp-grid">
    <div>
      <div class="pdp-main-box">
        <?php if (!empty($p['badge_pct'])): ?>
          <span class="pill-pct" style="position:absolute;top:14px;left:14px;"><?= htmlspecialchars($p['badge_pct']) ?></span>
        <?php endif; ?>
        <img id="pdp-main-img" src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>">
      </div>
      <div class="pdp-thumbs">
        <?php foreach ($p['gallery'] as $idx => $g): ?>
          <img class="pdp-thumb <?= $idx === 0 ? 'active' : '' ?>" src="../assets/images/<?= htmlspecialchars($g) ?>" alt="Thumbnail <?= $idx + 1 ?>">
        <?php endforeach; ?>
      </div>
    </div>

    <div>
      <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;">SKU: <?= htmlspecialchars($p['sku']) ?></div>
      <h1 style="margin:0 0 10px;font-size:26px;font-weight:500;"><?= htmlspecialchars($p['title']) ?></h1>
      <div class="stars-row" style="text-align:left;margin-bottom:14px;">
        ★★★★★ <span>(<?= $liveReviewCount ?> <?= $liveReviewCount === 1 ? 'review' : 'reviews' ?> • <?= number_format($avgRating, 1) ?>/5)</span>
      </div>
      <p style="color:var(--text-muted);line-height:1.6;font-size:14px;"><?= htmlspecialchars($p['short_desc']) ?></p>

      <div class="panel-card" style="box-shadow:none;margin:18px 0;">
        <?php if ($p['compare_price'] > $p['price']): ?>
          <div class="price-old" style="font-size:14px;">List price: <?= format_price((float)$p['compare_price']) ?></div>
        <?php endif; ?>
        <div class="price-now" style="font-size:28px;margin:4px 0 8px;"><?= format_price((float)$p['price']) ?></div>
        <div class="stock-label <?= $p['stock'] === 'in_stock' ? 'stock-in' : 'stock-low' ?>" style="text-align:left;">
          <?= $p['stock'] === 'in_stock' ? '✓ In stock' : '! Limited stock' ?>
        </div>

        <label style="display:block;font-size:12.5px;font-weight:600;margin:12px 0 6px;">Select variant / size</label>
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:14px;">
          <select id="pdp-variant" class="field-input" style="max-width:220px;">
            <?php foreach ($p['sizes'] as $sz): ?>
              <option value="<?= htmlspecialchars($sz) ?>"><?= htmlspecialchars($sz) ?></option>
            <?php endforeach; ?>
          </select>
          <input id="pdp-qty" type="number" min="1" value="1" class="field-input" style="width:76px;">
        </div>

        <button type="button" class="btn-blue-solid" data-add-cart="<?= htmlspecialchars($p['id']) ?>">🛒 Add to cart</button>
        <button type="button" class="btn-outline-blue" data-add-cart="<?= htmlspecialchars($p['id']) ?>" data-redirect="checkout.php">Buy Now</button>

        <div class="discount-dashed">
          <strong>50% Seasonal Bundle Offer!</strong> Eligible on selected textile &amp; footwear collections.
        </div>
      </div>

      <ul style="list-style:none;padding:0;margin:0;font-size:13px;color:var(--text-muted);line-height:2;">
        <?php foreach ($p['specs'] as $s): ?>
          <li>• <?= htmlspecialchars($s) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="section-band">
    <h2 style="margin:0 0 18px;font-size:20px;font-weight:500;">Similar Products</h2>
    <div class="products-grid-5">
      <?php foreach ($related as $p): ?>
        <?php include __DIR__ . '/_product_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </section>

  <?php
  $profileName = (string)($_SESSION['user_profile']['name'] ?? 'Verified Customer');
  render_purchases_review_widget([
      ['id' => $pid, 'title' => $catalog[$pid]['title']],
  ], $profileName, '#reviews');
  ?>

  <section class="section-band" style="margin-top:20px;" id="product-reviews-list">
    <div class="panel-card">
      <h3 style="margin:0 0 12px;font-size:18px;">
        Customer Reviews for <?= htmlspecialchars($catalog[$pid]['title']) ?> (<?= $liveReviewCount ?>)
      </h3>
      <?php if (empty($productReviews)): ?>
        <p style="margin:0;color:var(--text-muted);font-size:13.5px;">No reviews yet for this product. Be the first to review above.</p>
      <?php else: ?>
        <?php foreach (array_reverse($productReviews) as $rev): ?>
          <div style="border:1px solid var(--border-light);border-radius:6px;padding:12px 14px;background:#fafbfd;margin-bottom:10px;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
              <strong><?= htmlspecialchars($rev['author']) ?></strong>
              <span style="color:#f5c400;"><?= str_repeat('★', (int)$rev['rating']) . str_repeat('☆', 5 - (int)$rev['rating']) ?></span>
            </div>
            <div style="font-size:12px;color:var(--text-muted);margin:2px 0 6px;"><?= htmlspecialchars($rev['date']) ?></div>
            <p style="margin:0;font-size:13.5px;"><?= htmlspecialchars($rev['comment']) ?></p>
            <?php if (!empty($rev['reply'])): ?>
              <div style="margin-top:10px;padding:10px 12px;background:#eef5fc;border-left:3px solid var(--brand-blue);border-radius:4px;font-size:13px;">
                <strong>Admin Reply:</strong> <?= htmlspecialchars($rev['reply']) ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>
</main>

</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
