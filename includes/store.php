<?php
function store_dir(): string {
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    return $dir;
}

function store_read(string $name, array $default): array {
    $file = store_dir() . '/' . $name . '.json';
    if (!file_exists($file)) {
        store_write($name, $default);
        return $default;
    }
    $raw = @file_get_contents($file);
    $data = json_decode((string)$raw, true);
    return is_array($data) ? $data : $default;
}

function store_write(string $name, array $data): void {
    $file = store_dir() . '/' . $name . '.json';
    @file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function upload_media_file(string $fieldName, string $prefix = 'cms'): string {
    if (empty($_FILES[$fieldName]['name']) || !is_uploaded_file($_FILES[$fieldName]['tmp_name'])) {
        return '';
    }
    $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowed, true)) {
        return '';
    }
    if ($_FILES[$fieldName]['size'] > 4 * 1024 * 1024) {
        return '';
    }
    $dir = __DIR__ . '/../assets/uploads';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $fname = $prefix . '_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
    $dest = $dir . '/' . $fname;
    if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $dest)) {
        return 'assets/uploads/' . $fname;
    }
    return '';
}

function media_url(string $path, string $base): string {
    if ($path === '') return '';
    if (preg_match('#^https?://#i', $path)) return $path;
    $clean = ltrim($path, '/');
    if (str_starts_with($clean, 'assets/')) {
        return $base . $clean;
    }
    return $base . 'assets/images/' . $clean;
}

function get_categories_store(): array {
    return store_read('categories', [
        ['id' => 1, 'name' => 'Silk & Sarees', 'slug' => 'silk-sarees', 'products' => 1, 'image' => 'assets/images/cat-sarees.jpg'],
        ['id' => 2, 'name' => 'Cotton & Linen', 'slug' => 'cotton-linen', 'products' => 2, 'image' => 'assets/images/cat-kasavu.jpg'],
        ['id' => 3, 'name' => 'Bridal & Organza', 'slug' => 'bridal-organza', 'products' => 1, 'image' => 'assets/images/cat-kids-ethnic.jpg'],
    ]);
}

function get_orders_store(): array {
    return store_read('orders', [
        [
            'ref' => 'TX-KL9042',
            'date' => '2026-12-18',
            'status' => 'Delivered',
            'customer' => 'Archana Ajith',
            'email' => 'archana.ajith@example.in',
            'phone' => '+91 98470 11223',
            'address' => 'Nalanchira, Thiruvananthapuram, Kerala 695015',
            'delivery' => 'Rapid courier delivery',
            'payment' => 'UPI / Card',
            'total' => 4398.00,
            'items' => [
                ['title' => 'Balaramapuram Kasavu Saree, Pure Cotton Zari Border', 'qty' => 1, 'price' => 2499.00],
                ['title' => 'Onam Tissue Silk Saree, Contrast Pallu & Tassels', 'qty' => 1, 'price' => 1899.00],
            ],
        ],
    ]);
}

function get_cms_store(): array {
    return store_read('cms', [
        'slides' => [
            [
                'title' => 'Balaramapuram Kasavu & Festive Weaves',
                'subtitle' => 'Handloom cotton sarees, double mundu sets, and baby textiles crafted in Kerala.',
                'cta' => 'Shop Collection',
                'link' => 'index.php?tab=promotii#catalog',
                'image' => 'assets/images/slide-kasavu.jpg',
            ],
            [
                'title' => 'Onam Tissue Silk & Family Combos',
                'subtitle' => 'Lightweight zari borders and breathable fabrics for celebrations.',
                'cta' => 'Explore New Arrivals',
                'link' => 'index.php?tab=nou#catalog',
                'image' => 'assets/images/slide-festive.jpg',
            ],
        ],
        'kerala_categories' => [
            ['title' => 'Kasavu Sarees', 'subtitle' => 'Temple zari borders', 'image' => 'assets/images/cat-kasavu.jpg'],
            ['title' => 'Mundu & Shirts', 'subtitle' => 'Handloom men & boys', 'image' => 'assets/images/cat-kids-ethnic.jpg'],
            ['title' => 'Festive Silks', 'subtitle' => 'Tissue & organza drapes', 'image' => 'assets/images/cat-sarees.jpg'],
        ],
        'journal_guides' => [
            ['title' => 'How to Care for Pure Kasavu Zari', 'subtitle' => 'Storage & gentle wash guide', 'image' => 'assets/images/cat-kasavu.jpg'],
            ['title' => 'Choosing Mundu & Saree Lengths', 'subtitle' => 'Fit & drape sizing notes', 'image' => 'assets/images/cat-sarees.jpg'],
            ['title' => 'Baby-Safe Cotton Weaves', 'subtitle' => 'Breathable everyday textiles', 'image' => 'assets/images/cat-kids-ethnic.jpg'],
        ],
        'trust_strip' => [
            ['icon' => '★', 'title' => 'Kerala Handloom Direct', 'subtitle' => 'Authentic weaves & textiles'],
            ['icon' => '🛡', 'title' => 'Secure Ordering', 'subtitle' => 'Fast checkout from home'],
            ['icon' => '↻', 'title' => 'Click & Collect', 'subtitle' => 'Zero pickup fee in store'],
            ['icon' => '💬', 'title' => 'Specialist Support', 'subtitle' => 'Size & fabric guidance'],
        ],
        'footer' => [
            'brand_note' => 'Authentic Kerala handloom sarees, mundu sets, and baby-safe textiles with transparent INR pricing.',
            'address' => 'Nalanchira, Thiruvananthapuram, Kerala 695015',
            'phone' => '+91 471 254 0000',
            'email' => 'support@keralatextile.in',
            'copyright' => '© 2026 Chicco Textile Demo • Kerala Handloom Direct',
        ],
    ]);
}

function get_reviews_store(): array {
    return store_read('reviews', [
        [
            'id' => 'rev_1',
            'product_id' => 'p1',
            'author' => 'Meera Nair',
            'rating' => 5,
            'comment' => 'The kasavu zari border looks rich and the cotton is very soft for all-day wear.',
            'date' => '2026-12-20',
            'reply' => 'Thank you, Meera! We are glad you loved the Balaramapuram weave.',
            'reply_date' => '2026-12-21',
        ],
    ]);
}
