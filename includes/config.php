<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ASSET_VER', '26');
define('CURRENCY', '₹');
define('SITE_NAME', 'Chicco Textile Demo');

// Optional MySQL PDO fallback (gracefully uses session/JSON demo catalog if DB isn't configured)
$pdo = null;
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbName = getenv('DB_NAME') ?: 'textile_shop';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';

if (extension_loaded('pdo_mysql')) {
    try {
        $pdo = new PDO(
            "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
            $dbUser,
            $dbPass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 2,
            ]
        );
    } catch (Throwable $e) {
        $pdo = null;
    }
}

require_once __DIR__ . '/catalog.php';
require_once __DIR__ . '/store.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [
        'p1' => ['id' => 'p1', 'qty' => 1, 'variant' => 'Gold Kasavu / 6.2m + Blouse'],
        'p3' => ['id' => 'p3', 'qty' => 1, 'variant' => 'Maroon Gold / Free Size'],
    ];
}

if (!isset($_SESSION['wishlist']) || !is_array($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = ['p2'];
}

if (!isset($_SESSION['coupon'])) {
    $_SESSION['coupon'] = null;
}

if (!isset($_SESSION['user_profile']) || !is_array($_SESSION['user_profile'])) {
    $_SESSION['user_profile'] = [
        'name' => 'Archana Ajith',
        'phone' => '+91 98470 11223',
        'email' => 'archana.ajith@example.in',
        'address' => 'Nalanchira, Thiruvananthapuram, Kerala 695015',
        'avatar' => '',
    ];
}

if (!isset($_SESSION['orders']) || !is_array($_SESSION['orders'])) {
    $_SESSION['orders'] = get_orders_store();
}

function format_inr_num(float $amount): string {
    $neg = $amount < 0 ? '-' : '';
    $amount = abs($amount);
    $whole = (int)floor($amount);
    $frac = round($amount - $whole, 2);
    $s = (string)$whole;
    if (strlen($s) > 3) {
        $last3 = substr($s, -3);
        $rest = substr($s, 0, -3);
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $formatted = $rest . ',' . $last3;
    } else {
        $formatted = $s;
    }
    if ($frac > 0.009) {
        $dec = ltrim(number_format($frac, 2, '.', ''), '0');
        $formatted .= $dec;
    }
    return $neg . '₹' . $formatted;
}

function format_price(float $amount): string {
    return format_inr_num($amount);
}

function cart_totals(): array {
    $catalog = get_catalog();
    $subtotal = 0.0;
    $compareTotal = 0.0;
    $count = 0;
    $items = [];

    foreach ($_SESSION['cart'] as $key => $row) {
        $pid = $row['id'] ?? $key;
        if (!isset($catalog[$pid])) continue;
        $p = $catalog[$pid];
        $qty = max(1, (int)($row['qty'] ?? 1));
        $linePrice = $p['price'] * $qty;
        $lineCompare = max($p['compare_price'], $p['price']) * $qty;
        $subtotal += $linePrice;
        $compareTotal += $lineCompare;
        $count += $qty;
        $items[] = [
            'key' => $key,
            'product' => $p,
            'qty' => $qty,
            'variant' => $row['variant'] ?? ($p['sizes'][0] ?? 'Standard'),
            'line_total' => $linePrice,
            'line_compare' => $lineCompare,
        ];
    }

    $savings = max(0.0, $compareTotal - $subtotal);
    $couponDiscount = 0.0;
    if (!empty($_SESSION['coupon'])) {
        $code = strtoupper(trim($_SESSION['coupon']));
        if ($code === 'CHICCO10') $couponDiscount = round($subtotal * 0.10, 2);
        elseif ($code === 'SAVE120') $couponDiscount = min($subtotal, 120.0);
    }

    $shipping = ($subtotal >= 1499 || $subtotal == 0) ? 0.0 : 99.0;
    $total = max(0.0, $subtotal - $couponDiscount + $shipping);

    return [
        'items' => $items,
        'count' => $count,
        'subtotal' => $subtotal,
        'savings' => $savings,
        'coupon_discount' => $couponDiscount,
        'shipping' => $shipping,
        'total' => $total,
    ];
}
