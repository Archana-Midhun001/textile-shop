<?php
require_once __DIR__ . '/config/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        $error = 'Enter your name, a valid email, and a password (min 6 chars).';
    } else {
        $chk = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $error = 'Email is already registered.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)');
            $ins->execute([$name, $email, $phone, $hash, 'customer']);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            $_SESSION['role'] = 'customer';
            header('Location: /textile-shop/customer/index.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"><meta charset="utf-8"><title>Register — Textile Shop</title><link rel="stylesheet" href="/textile-shop/assets/css/style.css?v=22"></head>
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
    <h1>Register</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" style="display:grid;gap:0.85rem;">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label>Full Name <input type="text" name="full_name" required></label>
      <label>Email <input type="email" name="email" required></label>
      <label>Phone <input type="text" name="phone"></label>
      <label>Password <input type="password" name="password" required></label>
      <button type="submit" class="btn-primary">Create Account</button>
    </form>
  </div>
</main>
</body>
</html>
