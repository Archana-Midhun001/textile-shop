<?php
require_once __DIR__ . '/config/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, full_name, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        header('Location: ' . ($user['role'] === 'admin' ? '/textile-shop/admin/orders.php' : '/textile-shop/customer/index.php'));
        exit;
    }
    $error = 'Invalid email or password.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta charset="utf-8">
  <title>Login — Textile Shop</title>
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
    <h1>Login</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" style="display:grid;gap:0.85rem;">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label>Email <input type="email" name="email" value="archana@textileshop.local" required></label>
      <label>Password <input type="password" name="password" value="Password@123" required></label>
      <button type="submit" class="btn-primary">Sign In</button>
    </form>
    <p style="margin-top:1rem;font-size:0.9rem;">
      <a href="/textile-shop/admin/login.php">Admin Login</a> · <a href="/textile-shop/register.php">Register</a> · <a href="/textile-shop/customer/index.php">Catalog</a>
    </p>
  </div>
</main>
</body>
</html>
