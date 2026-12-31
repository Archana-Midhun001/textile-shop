CREATE DATABASE IF NOT EXISTS textile_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE textile_shop;

INSERT INTO categories (id, name, slug) VALUES
  (1, 'Silk & Sarees', 'silk-sarees'),
  (2, 'Cotton & Linen', 'cotton-linen'),
  (3, 'Bridal & Organza', 'bridal-organza')
ON DUPLICATE KEY UPDATE name = VALUES(name), slug = VALUES(slug);

-- Demo users (use admin/reset-password.php or the SQL below to set Password@123 via PHP password_hash)
INSERT INTO users (id, full_name, email, phone, password_hash, role) VALUES
  (1, 'Shop Admin', 'admin@textileshop.local', '+91 98470 00001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
  (2, 'Archana Ajith', 'archana@textileshop.local', '+91 98470 00002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), role = VALUES(role);

INSERT INTO coupons (code, discount_amount, min_subtotal, active) VALUES
  ('SILK100', 100.00, 500.00, 1),
  ('FESTIVE250', 250.00, 1200.00, 1)
ON DUPLICATE KEY UPDATE discount_amount = VALUES(discount_amount), active = VALUES(active);

INSERT INTO products (id, category_id, sku, name, description, base_price, discount_pct, is_promo, is_new, image_path) VALUES
  (1, 1, 'TEX-SLK-101', 'Banarasi Zari Silk Saree & Fabric', 'Handwoven festive silk with antique zari border, soft drape, and rich sheen.', 2400.00, 21, 1, 1, 'uploads/products/demo-silk.svg'),
  (2, 2, 'TEX-CTN-102', 'Organic Mulmul Cotton Dress Material', 'Breathable handloom cotton weave suited for kurtas, tunics, and summer tailoring.', 950.00, 15, 0, 1, 'uploads/products/demo-cotton.svg'),
  (3, 3, 'TEX-BRD-103', 'Embroidered Organza Bridal Dupatta', 'Sheer organza textile finished with delicate threadwork and scalloped edging.', 1850.00, 20, 1, 0, 'uploads/products/demo-organza.svg'),
  (4, 2, 'TEX-LIN-104', 'Washed Flax Linen Shirting Roll', 'Structured natural linen yardage for shirts, trousers, and studio separates.', 1350.00, 0, 0, 1, 'uploads/products/demo-linen.svg')
ON DUPLICATE KEY UPDATE name = VALUES(name), base_price = VALUES(base_price), discount_pct = VALUES(discount_pct), is_promo = VALUES(is_promo);

INSERT INTO product_variants (id, product_id, color_name, color_hex, size_label, stock_qty, price_override) VALUES
  (1, 1, 'Crimson Zari', '#b91c1c', '6.2m', 14, NULL),
  (2, 1, 'Royal Slate', '#334155', '6.2m', 4, 2550.00),
  (3, 2, 'Ivory Mist', '#e2e8f0', '2.5m', 22, NULL),
  (4, 2, 'Indigo Dye', '#1e3a8a', '5.0m', 9, 1780.00),
  (5, 3, 'Rose Blush', '#e11d48', '2.4m', 6, NULL),
  (6, 3, 'Champagne', '#d97706', '2.4m', 0, NULL),
  (7, 4, 'Oatmeal', '#a8a29e', '104', 12, NULL),
  (8, 4, 'Charcoal', '#1f2937', '80', 5, NULL),
  (9, 4, 'Sandstone', '#ca8a04', '75', 8, NULL)
ON DUPLICATE KEY UPDATE stock_qty = VALUES(stock_qty), price_override = VALUES(price_override);

INSERT IGNORE INTO wishlists (id, user_id, product_id, variant_id) VALUES
  (1, 2, 1, 1),
  (2, 2, 3, 5);

INSERT IGNORE INTO cart_items (id, user_id, product_id, variant_id, qty) VALUES
  (1, 2, 1, 1, 1),
  (2, 2, 2, 3, 2),
  (3, 2, 4, 7, 1);

INSERT IGNORE INTO orders (
  id, user_id, billing_type, customer_name, email, phone,
  shipping_method, address_line, city, state_region, notes,
  payment_method, subtotal, discount_total, shipping_fee, grand_total, status
) VALUES
  (1001, 2, 'individual', 'Archana Ajith', 'archana@textileshop.local', '+91 98470 00002',
   'courier', 'TC 14/882, Nalanchira Main Rd', 'Thiruvananthapuram', 'Kerala', 'Include blouse piece falls.',
   'cod', 3696.00, 250.00, 0.00, 3446.00, 'confirmed'),
  (1002, 2, 'business', 'Nalanchira Boutique', 'orders@boutique.local', '+91 98470 00099',
   'pickup', 'Store Pickup', 'Local Branch', 'N/A', 'Call 30 mins before arrival.',
   'bank_transfer', 1896.00, 100.00, 0.00, 1796.00, 'pending');

INSERT IGNORE INTO order_items (id, order_id, product_id, variant_id, qty, unit_price) VALUES
  (1, 1001, 1, 1, 1, 1896.00),
  (2, 1001, 2, 3, 2, 807.50),
  (3, 1002, 1, 1, 1, 1896.00);
