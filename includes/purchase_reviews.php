<?php
require_once __DIR__ . '/store.php';

function get_product_reviews_summary(string $pid, int $baseCount = 0): array {
    $allReviews = get_reviews_store();
    $matched = array_values(array_filter(
        $allReviews,
        fn($r) => (string)($r['product_id'] ?? '') === $pid
    ));

    $count = count($matched);
    $avg = 5.0;
    if ($count > 0) {
        $sum = 0;
        foreach ($matched as $r) {
            $sum += max(1, min(5, (int)($r['rating'] ?? 5)));
        }
        $avg = round($sum / $count, 1);
    }

    return [
        'reviews' => $matched,
        'count' => $count,
        'display_count' => $count > 0 ? $count : $baseCount,
        'avg_rating' => $avg,
    ];
}

function render_purchases_review_widget(array $purchases, string $defaultAuthor = '', string $redirectHash = '#reviews'): void {
    $allReviews = get_reviews_store();
    $latestByProduct = [];
    foreach ($allReviews as $r) {
        $pid = (string)($r['product_id'] ?? '');
        if ($pid !== '') {
            $latestByProduct[$pid] = $r;
        }
    }
    $labels = [1 => 'Poor', 2 => 'Fair', 3 => 'Good', 4 => 'Very Good', 5 => 'Excellent'];
    ?>
    <section class="purchases-review-wrap" id="reviews">
      <div class="purchase-step-badge">2</div>
      <div class="purchases-review-header">
        <h2>Your Purchases</h2>
        <p>Rate your purchases and tell us what you thought of them</p>
      </div>
      <p style="margin:0 0 16px;font-size:14.5px;color:#3b4148;">Please select and review your purchases below:</p>

      <form method="post" class="purchase-review-form" data-redirect-hash="<?= htmlspecialchars($redirectHash) ?>">
        <input type="hidden" name="form_type" value="purchases_review">
        <input type="hidden" name="reviewer_name" value="<?= htmlspecialchars($defaultAuthor !== '' ? $defaultAuthor : 'Verified Customer') ?>">

        <?php foreach ($purchases as $idx => $item):
            $pid = (string)($item['id'] ?? ('p' . ($idx + 1)));
            $title = (string)($item['title'] ?? 'Textile Purchase');
            $existing = $latestByProduct[$pid] ?? null;
            $rating = (int)($existing['rating'] ?? 5);
            if ($rating < 1 || $rating > 5) $rating = 5;
            $comment = (string)($existing['comment'] ?? '');
            $reply = (string)($existing['reply'] ?? '');
            $collapsed = ($idx > 0 && $comment === '') ? 'collapsed' : '';
        ?>
          <div class="purchase-review-card <?= $collapsed ?>" data-purchase-card>
            <div class="purchase-review-top" data-toggle-purchase>
              <div>
                <span class="purchase-review-title"><?= htmlspecialchars($title) ?></span>
                <?php if ($existing): ?>
                  <span class="purchase-review-sub">• Latest rating: <?= $rating ?> ★</span>
                <?php endif; ?>
              </div>
              <span class="purchase-review-chevron">⌃</span>
            </div>
            <div class="purchase-review-body">
              <input type="hidden" name="reviews[<?= htmlspecialchars($pid) ?>][title]" value="<?= htmlspecialchars($title) ?>">
              <div class="purchase-rating-label">Your current rating of this purchase <span>*</span></div>

              <div class="star-picker-row" data-star-picker>
                <input type="hidden" name="reviews[<?= htmlspecialchars($pid) ?>][rating]" value="<?= $rating ?>" data-rating-input>
                <?php for ($s = 1; $s <= 5; $s++): ?>
                  <button type="button" class="star-picker-item <?= $s <= $rating ? 'active' : '' ?>" data-star-val="<?= $s ?>" aria-label="<?= $s ?> stars">
                    <svg class="star-picker-svg" viewBox="0 0 24 24" aria-hidden="true">
                      <path d="M12 2.2l2.95 6.08 6.7.95-4.86 4.7 1.16 6.67L12 17.13l-6.01 3.17 1.16-6.67-4.86-4.7 6.7-.95L12 2.2z"/>
                    </svg>
                    <span class="star-picker-caption"><?= $s === 5 ? $labels[5] : '' ?></span>
                  </button>
                <?php endfor; ?>
              </div>

              <div class="purchase-rating-label">Write your review <span>*</span></div>
              <div class="purchase-review-textarea-wrap">
                <textarea
                  name="reviews[<?= htmlspecialchars($pid) ?>][comment]"
                  placeholder="You have rated them <?= $rating ?> stars - Can you tell us why?"
                  data-review-textarea
                ></textarea>
                <div class="purchase-review-textarea-footer"></div>
              </div>

              <?php if ($reply !== ''): ?>
                <div style="margin-top:12px;padding:10px 14px;background:#eef5fc;border-left:3px solid #16498a;border-radius:4px;font-size:13px;">
                  <strong>Admin Reply:</strong> <?= htmlspecialchars($reply) ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>

        <div class="purchase-done-row">
          <div>
            <button type="submit" class="btn-done-teal">I'm done!</button>
            <div class="purchase-terms-note">
              By clicking I'm done! you agree to our <a href="account.php">Terms &amp; Conditions</a>
            </div>
          </div>
          <div class="purchase-required-note">*Required fields</div>
        </div>
      </form>
    </section>
    <?php
}

function handle_purchases_review_post(array $catalog): bool {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['form_type'] ?? '') !== 'purchases_review') {
        return false;
    }
    $author = trim((string)($_POST['reviewer_name'] ?? ''));
    if ($author === '' && !empty($_SESSION['user_profile']['name'])) {
        $author = (string)$_SESSION['user_profile']['name'];
    }
    if ($author === '') $author = 'Verified Customer';

    $submitted = $_POST['reviews'] ?? [];
    if (!is_array($submitted)) return true;

    $allReviews = get_reviews_store();
    $addedAny = false;

    foreach ($submitted as $pid => $entry) {
        $pid = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$pid);
        if ($pid === '' || !is_array($entry)) continue;
        $comment = trim((string)($entry['comment'] ?? ''));
        $rawRating = $entry['rating'] ?? ($entry['rating_fallback'] ?? 5);
        $rating = max(1, min(5, (int)$rawRating));
        if ($comment === '') continue;

        $allReviews[] = [
            'id' => 'rev_' . $pid . '_' . uniqid(),
            'product_id' => $pid,
            'product_title' => (string)($entry['title'] ?? ($catalog[$pid]['title'] ?? $pid)),
            'author' => $author,
            'rating' => $rating,
            'comment' => $comment,
            'date' => date('Y-m-d'),
            'reply' => '',
            'reply_date' => '',
        ];
        $addedAny = true;
    }

    if ($addedAny) {
        store_write('reviews', $allReviews);
    }
    return true;
}
