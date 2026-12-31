<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/purchase_reviews.php';

$catalog = get_catalog();
$reviews = get_reviews_store();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['admin_action'] ?? '') === 'reply_review') {
    $revId = trim((string)($_POST['review_id'] ?? ''));
    $replyText = trim((string)($_POST['reply'] ?? ''));
    foreach ($reviews as &$r) {
        if ((string)($r['id'] ?? '') === $revId) {
            $r['reply'] = $replyText;
            $r['reply_date'] = date('Y-m-d');
            break;
        }
    }
    unset($r);
    store_write('reviews', $reviews);
    header('Location: reviews.php?saved=1');
    exit;
}

// Build Reviewed Products Summary (grouped by product_id)
$reviewedSummary = [];
foreach ($reviews as $r) {
    $pid = (string)($r['product_id'] ?? '');
    if ($pid === '') continue;
    if (!isset($reviewedSummary[$pid])) {
        $title = (string)($r['product_title'] ?? ($catalog[$pid]['title'] ?? $pid));
        $reviewedSummary[$pid] = [
            'product_id' => $pid,
            'product_title' => $title,
            'count' => 0,
            'rating_sum' => 0,
            'latest_date' => (string)($r['date'] ?? ''),
        ];
    }
    $reviewedSummary[$pid]['count']++;
    $reviewedSummary[$pid]['rating_sum'] += max(1, min(5, (int)($r['rating'] ?? 5)));
    $d = (string)($r['date'] ?? '');
    if ($d !== '' && $d > $reviewedSummary[$pid]['latest_date']) {
        $reviewedSummary[$pid]['latest_date'] = $d;
    }
}

$pageTitle = 'Reviews — Admin';
$activeNav = 'reviews';
require_once __DIR__ . '/_layout.php';
?>
<div class="admin-card" style="margin-bottom:18px;">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px;">
    <div>
      <h2 style="margin:0;font-size:18px;">Reviewed Products Summary</h2>
      <div style="font-size:12.5px;color:#64748b;">Products that have received customer reviews, with IDs, counts, and average ratings.</div>
    </div>
    <span style="font-size:12.5px;font-weight:600;color:#0f172a;">
      <?= count($reviewedSummary) ?> product(s) reviewed • <?= count($reviews) ?> total review(s)
    </span>
  </div>

  <?php if (empty($reviewedSummary)): ?>
    <p style="margin:0;color:#64748b;font-size:13.5px;">No products have been reviewed yet.</p>
  <?php else: ?>
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
          <tr style="border-bottom:1px solid #e2e8f0;text-align:left;color:#475569;">
            <th style="padding:8px 10px;">Product</th>
            <th style="padding:8px 10px;">Product ID</th>
            <th style="padding:8px 10px;">Reviews</th>
            <th style="padding:8px 10px;">Avg Rating</th>
            <th style="padding:8px 10px;">Latest Date</th>
            <th style="padding:8px 10px;">Page</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($reviewedSummary as $row):
            $avg = round($row['rating_sum'] / max(1, $row['count']), 1);
            $pid = $row['product_id'];
          ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
              <td style="padding:9px 10px;font-weight:600;"><?= htmlspecialchars($row['product_title']) ?></td>
              <td style="padding:9px 10px;font-family:monospace;color:#334155;"><?= htmlspecialchars($pid) ?></td>
              <td style="padding:9px 10px;"><?= (int)$row['count'] ?></td>
              <td style="padding:9px 10px;color:#b45309;font-weight:600;"><?= number_format($avg, 1) ?> ★</td>
              <td style="padding:9px 10px;color:#64748b;"><?= htmlspecialchars($row['latest_date']) ?></td>
              <td style="padding:9px 10px;">
                <a href="../customer/product.php?id=<?= urlencode($pid) ?>#product-reviews-list" style="color:#16498a;font-weight:600;">View</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<div class="admin-card">
  <h2 style="margin:0 0 12px;font-size:18px;">All Customer Reviews</h2>
  <?php if (!empty($_GET['saved'])): ?>
    <div style="padding:10px 14px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;border-radius:6px;margin-bottom:12px;font-size:13px;">
      Reply saved.
    </div>
  <?php endif; ?>

  <?php if (empty($reviews)): ?>
    <p style="margin:0;color:#64748b;font-size:13.5px;">No reviews submitted yet.</p>
  <?php else: ?>
    <?php foreach (array_reverse($reviews) as $rev):
      $pid = (string)($rev['product_id'] ?? '');
      $title = (string)($rev['product_title'] ?? ($catalog[$pid]['title'] ?? $pid));
    ?>
      <div style="border:1px solid #e2e8f0;border-radius:8px;padding:14px;margin-bottom:12px;background:#fff;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
          <div>
            <strong><?= htmlspecialchars($title) ?></strong>
            <span style="font-size:12px;color:#64748b;font-family:monospace;">(<?= htmlspecialchars($pid) ?>)</span>
          </div>
          <span style="color:#f5c400;"><?= str_repeat('★', (int)($rev['rating'] ?? 5)) . str_repeat('☆', 5 - (int)($rev['rating'] ?? 5)) ?></span>
        </div>
        <div style="font-size:12px;color:#64748b;margin:4px 0 8px;">
          By <strong><?= htmlspecialchars((string)($rev['author'] ?? 'Verified Customer')) ?></strong> • <?= htmlspecialchars((string)($rev['date'] ?? '')) ?>
        </div>
        <p style="margin:0 0 10px;font-size:13.5px;"><?= htmlspecialchars((string)($rev['comment'] ?? '')) ?></p>
        <form method="post" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
          <input type="hidden" name="admin_action" value="reply_review">
          <input type="hidden" name="review_id" value="<?= htmlspecialchars((string)($rev['id'] ?? '')) ?>">
          <input type="text" name="reply" value="<?= htmlspecialchars((string)($rev['reply'] ?? '')) ?>" placeholder="Write an admin reply..." style="flex:1;min-width:220px;padding:7px 10px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;">
          <button type="submit" style="padding:7px 14px;border:0;border-radius:6px;background:#16498a;color:#fff;font-weight:600;cursor:pointer;font-size:13px;">Save Reply</button>
        </form>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
<?php
require_once __DIR__ . '/_layout_end.php';
