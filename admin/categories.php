<?php
$pageHeading = 'Categories';
$pageTitle = 'Categories — Admin';
require_once __DIR__ . '/_layout.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';
    if ($act === 'add') {
        $name = trim((string)($_POST['cat_name'] ?? ''));
        $slug = trim((string)($_POST['cat_slug'] ?? '')) ?: strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
        $img = upload_media_file('cat_image', 'cat') ?: 'assets/images/cat-sarees.jpg';
        if ($name !== '') {
            $nextId = empty($categories) ? 1 : max(array_column($categories, 'id')) + 1;
            $categories[] = ['id' => $nextId, 'name' => $name, 'slug' => $slug, 'products' => 0, 'image' => $img];
            store_write('categories', $categories);
            $msg = 'Category added with image.';
        }
    } elseif ($act === 'edit') {
        $cid = (int)($_POST['cat_id'] ?? 0);
        $name = trim((string)($_POST['cat_name'] ?? ''));
        $img = upload_media_file('cat_image', 'cat');
        foreach ($categories as &$c) {
            if ((int)$c['id'] === $cid) {
                if ($name !== '') $c['name'] = $name;
                if ($img !== '') $c['image'] = $img;
            }
        }
        unset($c);
        store_write('categories', $categories);
        $msg = 'Category updated.';
    } elseif ($act === 'delete') {
        $cid = (int)($_POST['cat_id'] ?? 0);
        $categories = array_values(array_filter($categories, fn($c) => (int)$c['id'] !== $cid));
        store_write('categories', $categories);
        $msg = 'Category deleted.';
    }
}
?>
<?php if ($msg): ?><div class="adm-alert-ok"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<section class="adm-card" style="margin-bottom:16px;">
  <h2 style="margin:0 0 12px;font-size:16px;">Add Category</h2>
  <form method="post" enctype="multipart/form-data" style="display:flex;flex-wrap:wrap;gap:10px;">
    <input type="hidden" name="action" value="add">
    <input class="adm-input" style="max-width:240px;" type="text" name="cat_name" placeholder="Category Name" required>
    <input class="adm-input" style="max-width:180px;" type="text" name="cat_slug" placeholder="slug (optional)">
    <input class="adm-input" style="max-width:240px;" type="file" name="cat_image" accept="image/*">
    <button class="adm-btn-green" type="submit">+ Add Category</button>
  </form>
</section>
<section class="adm-card">
  <table class="adm-table">
    <thead><tr><th>ID</th><th>Image</th><th>Name</th><th>Slug</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($categories as $c): ?>
        <tr>
          <td>#<?= (int)$c['id'] ?></td>
          <td><img src="<?= htmlspecialchars(media_url((string)($c['image'] ?? ''), '../')) ?>" style="width:64px;height:44px;object-fit:cover;border-radius:6px;"></td>
          <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
          <td><?= htmlspecialchars($c['slug']) ?></td>
          <td>
            <form method="post" enctype="multipart/form-data" style="display:flex;flex-wrap:wrap;gap:6px;">
              <input type="hidden" name="cat_id" value="<?= (int)$c['id'] ?>">
              <input class="adm-input" style="width:150px;" type="text" name="cat_name" value="<?= htmlspecialchars($c['name']) ?>">
              <input type="file" name="cat_image" accept="image/*" style="max-width:160px;">
              <button class="adm-btn-outline" type="submit" name="action" value="edit">Edit</button>
              <button class="adm-btn-outline" style="color:var(--adm-red);" type="submit" name="action" value="delete">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php require_once __DIR__ . '/_layout_end.php'; ?>
