<?php
$pageHeading = 'Theme & CMS';
$pageTitle = 'Theme & CMS — Admin';
require_once __DIR__ . '/_layout.php';

$cms = get_cms_store();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sec = $_POST['section'] ?? '';
    if ($sec === 'slides') {
        foreach ($cms['slides'] as $i => &$sl) {
            $sl['title'] = trim((string)($_POST["slide_title_{$i}"] ?? $sl['title']));
            $sl['subtitle'] = trim((string)($_POST["slide_sub_{$i}"] ?? $sl['subtitle']));
            $sl['cta'] = trim((string)($_POST["slide_cta_{$i}"] ?? $sl['cta']));
            $up = upload_media_file("slide_img_{$i}", "slide_{$i}");
            if ($up !== '') $sl['image'] = $up;
        }
        unset($sl);
        $msg = 'Hero slider saved.';
    } elseif ($sec === 'kerala') {
        foreach ($cms['kerala_categories'] as $i => &$kc) {
            $kc['title'] = trim((string)($_POST["kc_title_{$i}"] ?? $kc['title']));
            $kc['subtitle'] = trim((string)($_POST["kc_sub_{$i}"] ?? $kc['subtitle']));
            $up = upload_media_file("kc_img_{$i}", "kc_{$i}");
            if ($up !== '') $kc['image'] = $up;
        }
        unset($kc);
        $msg = 'Kerala Company Categories saved.';
    } elseif ($sec === 'journal') {
        foreach ($cms['journal_guides'] as $i => &$jg) {
            $jg['title'] = trim((string)($_POST["jg_title_{$i}"] ?? $jg['title']));
            $jg['subtitle'] = trim((string)($_POST["jg_sub_{$i}"] ?? $jg['subtitle']));
            $up = upload_media_file("jg_img_{$i}", "jg_{$i}");
            if ($up !== '') $jg['image'] = $up;
        }
        unset($jg);
        $msg = 'Journal & Guides saved.';
    } elseif ($sec === 'footer') {
        foreach ($cms['trust_strip'] as $i => &$ts) {
            $ts['icon'] = trim((string)($_POST["ts_icon_{$i}"] ?? $ts['icon']));
            $ts['title'] = trim((string)($_POST["ts_title_{$i}"] ?? $ts['title']));
            $ts['subtitle'] = trim((string)($_POST["ts_sub_{$i}"] ?? $ts['subtitle']));
        }
        unset($ts);
        foreach (['brand_note','address','phone','email','copyright'] as $k) {
            $cms['footer'][$k] = trim((string)($_POST["footer_{$k}"] ?? $cms['footer'][$k]));
        }
        $msg = 'Trust strip & footer saved.';
    }
    store_write('cms', $cms);
}
?>
<?php if ($msg): ?><div class="adm-alert-ok"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="adm-card" style="margin-bottom:16px;">
  <input type="hidden" name="section" value="slides">
  <h2 style="margin:0 0 12px;font-size:16px;">Hero Slider Images</h2>
  <div class="adm-grid-2">
    <?php foreach ($cms['slides'] as $i => $sl): ?>
      <div class="adm-card">
        <img src="<?= htmlspecialchars(media_url((string)$sl['image'], '../')) ?>" style="width:100%;height:130px;object-fit:cover;border-radius:8px;margin-bottom:8px;">
        <input class="adm-input" style="margin-bottom:8px;" type="text" name="slide_title_<?= $i ?>" value="<?= htmlspecialchars($sl['title']) ?>">
        <input class="adm-input" style="margin-bottom:8px;" type="text" name="slide_sub_<?= $i ?>" value="<?= htmlspecialchars($sl['subtitle']) ?>">
        <input class="adm-input" style="margin-bottom:8px;" type="text" name="slide_cta_<?= $i ?>" value="<?= htmlspecialchars($sl['cta']) ?>">
        <input type="file" name="slide_img_<?= $i ?>" accept="image/*">
      </div>
    <?php endforeach; ?>
  </div>
  <button class="adm-btn-green" style="margin-top:12px;" type="submit">Save Slider</button>
</form>

<form method="post" enctype="multipart/form-data" class="adm-card" style="margin-bottom:16px;">
  <input type="hidden" name="section" value="kerala">
  <h2 style="margin:0 0 12px;font-size:16px;">Kerala Company Category Images</h2>
  <div class="adm-grid-3">
    <?php foreach ($cms['kerala_categories'] as $i => $kc): ?>
      <div class="adm-card">
        <img src="<?= htmlspecialchars(media_url((string)$kc['image'], '../')) ?>" style="width:100%;height:120px;object-fit:cover;border-radius:8px;margin-bottom:8px;">
        <input class="adm-input" style="margin-bottom:8px;" type="text" name="kc_title_<?= $i ?>" value="<?= htmlspecialchars($kc['title']) ?>">
        <input class="adm-input" style="margin-bottom:8px;" type="text" name="kc_sub_<?= $i ?>" value="<?= htmlspecialchars($kc['subtitle']) ?>">
        <input type="file" name="kc_img_<?= $i ?>" accept="image/*">
      </div>
    <?php endforeach; ?>
  </div>
  <button class="adm-btn-green" style="margin-top:12px;" type="submit">Save Kerala Categories</button>
</form>

<form method="post" enctype="multipart/form-data" class="adm-card" style="margin-bottom:16px;">
  <input type="hidden" name="section" value="journal">
  <h2 style="margin:0 0 12px;font-size:16px;">Journal &amp; Guides</h2>
  <div class="adm-grid-3">
    <?php foreach ($cms['journal_guides'] as $i => $jg): ?>
      <div class="adm-card">
        <img src="<?= htmlspecialchars(media_url((string)$jg['image'], '../')) ?>" style="width:100%;height:120px;object-fit:cover;border-radius:8px;margin-bottom:8px;">
        <input class="adm-input" style="margin-bottom:8px;" type="text" name="jg_title_<?= $i ?>" value="<?= htmlspecialchars($jg['title']) ?>">
        <input class="adm-input" style="margin-bottom:8px;" type="text" name="jg_sub_<?= $i ?>" value="<?= htmlspecialchars($jg['subtitle']) ?>">
        <input type="file" name="jg_img_<?= $i ?>" accept="image/*">
      </div>
    <?php endforeach; ?>
  </div>
  <button class="adm-btn-green" style="margin-top:12px;" type="submit">Save Journal &amp; Guides</button>
</form>

<form method="post" class="adm-card">
  <input type="hidden" name="section" value="footer">
  <h2 style="margin:0 0 12px;font-size:16px;">Trust Strip &amp; Footer</h2>
  <div class="adm-grid-2" style="margin-bottom:12px;">
    <?php foreach ($cms['trust_strip'] as $i => $ts): ?>
      <div class="adm-card">
        <input class="adm-input" style="margin-bottom:6px;" type="text" name="ts_icon_<?= $i ?>" value="<?= htmlspecialchars($ts['icon']) ?>">
        <input class="adm-input" style="margin-bottom:6px;" type="text" name="ts_title_<?= $i ?>" value="<?= htmlspecialchars($ts['title']) ?>">
        <input class="adm-input" type="text" name="ts_sub_<?= $i ?>" value="<?= htmlspecialchars($ts['subtitle']) ?>">
      </div>
    <?php endforeach; ?>
  </div>
  <div class="adm-grid-2">
    <input class="adm-input" type="text" name="footer_brand_note" value="<?= htmlspecialchars($cms['footer']['brand_note']) ?>">
    <input class="adm-input" type="text" name="footer_address" value="<?= htmlspecialchars($cms['footer']['address']) ?>">
    <input class="adm-input" type="text" name="footer_phone" value="<?= htmlspecialchars($cms['footer']['phone']) ?>">
    <input class="adm-input" type="text" name="footer_email" value="<?= htmlspecialchars($cms['footer']['email']) ?>">
  </div>
  <input class="adm-input" style="margin-top:10px;" type="text" name="footer_copyright" value="<?= htmlspecialchars($cms['footer']['copyright']) ?>">
  <button class="adm-btn-green" style="margin-top:12px;" type="submit">Save Trust Strip &amp; Footer</button>
</form>
<?php require_once __DIR__ . '/_layout_end.php'; ?>
