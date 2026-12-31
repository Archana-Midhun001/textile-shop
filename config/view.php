<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION['csrf_token'];
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(): void
    {
        $token = (string)($_POST['csrf_token'] ?? '');
        $sessionToken = (string)($_SESSION['csrf_token'] ?? '');
        if ($token === '' || !hash_equals($sessionToken, $token)) {
            http_response_code(403);
            exit('Invalid CSRF token.');
        }
    }
}

if (!function_exists('store_settings')) {
    function store_settings(): array
    {
        $defaults = [
            'store_name' => 'Textile Shop',
            'support_phone' => '+91 98470 00001',
            'free_shipping_threshold' => 1500.0,
            'shipping_fee' => 99.0,
            'pickup_location' => 'Nalanchira, Thiruvananthapuram',
        ];
        $path = __DIR__ . '/store_settings.json';
        if (!is_file($path)) {
            return $defaults;
        }
        $decoded = json_decode((string)file_get_contents($path), true);
        return is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }
}
