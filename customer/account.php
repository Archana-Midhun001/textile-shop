<?php
require_once __DIR__ . '/../includes/config.php';

$savedMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));

    if ($name === '' || $phone === '' || $address === '') {
        $errorMsg = 'Please fill in your name, phone number, and address.';
    } else {
        $_SESSION['user_profile']['name'] = $name;
        $_SESSION['user_profile']['phone'] = $phone;
        $_SESSION['user_profile']['email'] = $email !== '' ? $email : ($_SESSION['user_profile']['email'] ?? '');
        $_SESSION['user_profile']['address'] = $address;

        if (!empty($_FILES['avatar']['name']) && is_uploaded_file($_FILES['avatar']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $allowed, true)) {
                $errorMsg = 'Profile picture must be JPG, PNG, or WEBP.';
            } elseif ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
                $errorMsg = 'Profile picture must be under 2 MB.';
            } else {
                $uploadDir = __DIR__ . '/../assets/uploads';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }
                $filename = 'avatar_' . time() . '.' . $ext;
                $dest = $uploadDir . '/' . $filename;
                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $dest)) {
                    $_SESSION['user_profile']['avatar'] = 'assets/uploads/' . $filename;
                } else {
                    $errorMsg = 'Could not save uploaded profile picture.';
                }
            }
        }

        if ($errorMsg === '') {
            $savedMsg = 'Account details updated successfully.';
        }
    }
}

$pageTitle = 'My Account — Kerala Textile & Chicco UI';
require_once __DIR__ . '/../includes/header.php';

$profile = $_SESSION['user_profile'];
$orders = $_SESSION['orders'];
$avatarSrc = !empty($profile['avatar']) ? '../' . ltrim($profile['avatar'], '/') : '';
?>
<main class="page-wrap">
  <div class="breadcrumb"><a href="index.php">Home</a> / <span>My Account</span></div>

  <?php if ($savedMsg): ?>
    <div class="alert-success"><?= htmlspecialchars($savedMsg) ?></div>
  <?php endif; ?>
  <?php if ($errorMsg): ?>
    <div class="alert-error"><?= htmlspecialchars($errorMsg) ?></div>
  <?php endif; ?>

  <div class="account-grid">
    <section class="panel-card">
      <div class="account-header-card">
        <div class="avatar-preview">
          <?php if ($avatarSrc): ?>
            <img src="<?= htmlspecialchars($avatarSrc) ?>" alt="Profile Picture">
          <?php else: ?>
            <span><?= strtoupper(substr($profile['name'] ?: 'A', 0, 1)) ?></span>
          <?php endif; ?>
        </div>
        <div>
          <h1 style="margin:0;font-size:22px;"><?= htmlspecialchars($profile['name']) ?></h1>
          <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
            <?= htmlspecialchars($profile['phone']) ?> • <?= htmlspecialchars($profile['email']) ?>
          </div>
          <div style="color:var(--text-dark);font-size:12.5px;margin-top:4px;">
            <?= htmlspecialchars($profile['address']) ?>
          </div>
        </div>
      </div>

      <form method="post" enctype="multipart/form-data" style="margin-top:20px;">
        <div class="form-grid-2">
          <div>
            <label class="field-label">Full Name</label>
            <input class="field-input" type="text" name="name" value="<?= htmlspecialchars($profile['name']) ?>" required>
          </div>
          <div>
            <label class="field-label">Phone Number</label>
            <input class="field-input" type="tel" name="phone" value="<?= htmlspecialchars($profile['phone']) ?>" required>
          </div>
          <div>
            <label class="field-label">Email</label>
            <input class="field-input" type="email" name="email" value="<?= htmlspecialchars($profile['email']) ?>">
          </div>
          <div>
            <label class="field-label">Profile Picture (JPG, PNG, WEBP)</label>
            <input class="field-input" type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
          </div>
        </div>

        <div style="margin-bottom:16px;">
          <label class="field-label">Delivery Address</label>
          <textarea class="field-textarea" name="address" rows="3" required><?= htmlspecialchars($profile['address']) ?></textarea>
        </div>

        <button type="submit" class="btn-blue-solid" style="width:auto;padding:11px 26px;">Save Account Details</button>
      </form>
    </section>

    <aside class="panel-card">
      <h2 style="margin:0 0 14px;font-size:18px;">Order Details</h2>
      <?php if (empty($orders)): ?>
        <p style="color:var(--text-muted);">No orders yet.</p>
      <?php else: ?>
        <div class="orders-list">
          <?php foreach ($orders as $ord): ?>
            <div class="order-box">
              <div class="order-top">
                <strong>Order #<?= htmlspecialchars($ord['ref']) ?></strong>
                <span class="order-status"><?= htmlspecialchars($ord['status']) ?></span>
              </div>
              <div class="order-meta">
                <?= htmlspecialchars($ord['date']) ?> • <?= htmlspecialchars($ord['delivery']) ?> • <?= htmlspecialchars($ord['payment']) ?>
              </div>
              <ul class="order-items">
                <?php foreach ($ord['items'] as $it): ?>
                  <li>
                    <span><?= htmlspecialchars($it['title']) ?> ×<?= (int)$it['qty'] ?></span>
                    <strong><?= format_price((float)$it['price'] * (int)$it['qty']) ?></strong>
                  </li>
                <?php endforeach; ?>
              </ul>
              <div class="order-total">
                <span>Total Paid</span>
                <strong><?= format_price((float)$ord['total']) ?></strong>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </aside>
  </div>
</main>

<?php
require_once __DIR__ . '/../includes/purchase_reviews.php';
$catalogAll = get_catalog();
if (handle_purchases_review_post($catalogAll)) {
    header('Location: account.php?reviewed=1#reviews');
    exit;
}
$purchasedItems = [];
$seenPids = [];
foreach ($orders as $ord) {
    foreach (($ord['items'] ?? []) as $it) {
        $title = (string)($it['title'] ?? '');
        $matchedId = '';
        foreach ($catalogAll as $cid => $cp) {
            if (strcasecmp($cp['title'], $title) === 0) {
                $matchedId = $cid;
                break;
            }
        }
        if ($matchedId === '') $matchedId = 'p1';
        if (!isset($seenPids[$matchedId])) {
            $seenPids[$matchedId] = true;
            $purchasedItems[] = ['id' => $matchedId, 'title' => $title ?: $catalogAll[$matchedId]['title']];
        }
    }
}
if (empty($purchasedItems)) {
    $purchasedItems[] = ['id' => 'p1', 'title' => $catalogAll['p1']['title']];
}
render_purchases_review_widget($purchasedItems, (string)($profile['name'] ?? 'Customer'), '#reviews');
?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
