<?php
require_once __DIR__ . '/../config/db.php';

if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin') {
    header('Location: /textile-shop/admin/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id, full_name, password_hash, role FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($pass, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$admin['id'];
        $_SESSION['user_name'] = $admin['full_name'];
        $_SESSION['role'] = 'admin';
        header('Location: /textile-shop/admin/dashboard.php');
        exit;
    }
    $error = 'Invalid admin email or password.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="utf-8">
  <title>Admin Login — Textile Shop</title>
  <link rel="stylesheet" href="/textile-shop/assets/css/style.css?v=22">
</head>
<body>
<header class="shop-header" style="margin-bottom:1.5rem;">
  <div class="header-main">
    <a class="brand" href="/textile-shop/customer/index.php">TEXTILE SHOP</a>
    <div class="header-actions" style="margin-left:auto;">
      <a href="/textile-shop/customer/index.php">Catalog</a>
      <a href="/textile-shop/customer/wishlist.php">Wishlist</a>
      <a href="/textile-shop/customer/cart.php">Cart</a>
      <a href="/textile-shop/customer/checkout.php">Checkout</a>
      <a href="/textile-shop/customer/orders.php">Orders</a>
      <a href="/textile-shop/login.php">Login</a>
      <a href="/textile-shop/register.php">Register</a>
      <a href="/textile-shop/admin/login.php">Admin</a>
    </div>
  </div>
</header>

<main class="shop-container" style="max-width:440px;margin-top:3rem;">
  <div class="checkout-form">
    <h1>Admin Login</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" style="display:grid;gap:0.85rem;">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label>Admin Email <input type="email" name="email" value="admin@textileshop.local" required></label>
      <label>Password <input type="password" name="password" value="Password@123" required></label>
      <button type="submit" class="btn-primary">Sign In as Admin</button>
    </form>
    <p style="margin-top:1rem;font-size:0.9rem;">
      <a href="/textile-shop/login.php">Customer Login</a> · <a href="/textile-shop/customer/index.php">Storefront</a>
    </p>
  </div>
</main>
</body>
</html>
