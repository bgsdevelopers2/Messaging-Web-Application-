-- Multi-Vendor Online Grocery Management System (MVOGMS)
-- Cloudflare D1 (SQLite) Schema & Seed Data
-- Note: Cloudflare D1 manages transactions automatically; do not use BEGIN TRANSACTION / COMMIT.

PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS order_list;
DROP TABLE IF EXISTS cart_list;
DROP TABLE IF EXISTS product_list;
DROP TABLE IF EXISTS category_list;
DROP TABLE IF EXISTS vendor_list;
DROP TABLE IF EXISTS client_list;
DROP TABLE IF EXISTS shop_type_list;
DROP TABLE IF EXISTS system_info;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  firstname TEXT NOT NULL,
  lastname TEXT NOT NULL,
  username TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  avatar TEXT DEFAULT NULL,
  last_login TEXT DEFAULT NULL,
  type INTEGER NOT NULL DEFAULT 1 CHECK (type IN (1, 2)),
  date_added TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL
);

CREATE TABLE system_info (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  meta_field TEXT NOT NULL UNIQUE,
  meta_value TEXT NOT NULL
);

CREATE TABLE shop_type_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
  delete_flag INTEGER NOT NULL DEFAULT 0 CHECK (delete_flag IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL
);

CREATE TABLE vendor_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT NOT NULL UNIQUE,
  shop_type_id INTEGER NOT NULL,
  shop_name TEXT NOT NULL,
  shop_owner TEXT NOT NULL,
  contact TEXT NOT NULL,
  username TEXT NOT NULL,
  password TEXT NOT NULL,
  avatar TEXT DEFAULT NULL,
  status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
  delete_flag INTEGER NOT NULL DEFAULT 0 CHECK (delete_flag IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL,
  FOREIGN KEY (shop_type_id) REFERENCES shop_type_list(id) ON DELETE RESTRICT
);

CREATE TABLE client_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT NOT NULL UNIQUE,
  firstname TEXT NOT NULL,
  middlename TEXT DEFAULT NULL,
  lastname TEXT NOT NULL,
  gender TEXT NOT NULL CHECK (gender IN ('Male', 'Female', 'Other')),
  contact TEXT NOT NULL,
  address TEXT NOT NULL,
  email TEXT NOT NULL,
  password TEXT NOT NULL,
  avatar TEXT DEFAULT NULL,
  status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
  delete_flag INTEGER NOT NULL DEFAULT 0 CHECK (delete_flag IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL
);

CREATE TABLE category_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  vendor_id INTEGER NOT NULL,
  name TEXT NOT NULL,
  description TEXT NOT NULL,
  status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
  delete_flag INTEGER NOT NULL DEFAULT 0 CHECK (delete_flag IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL,
  FOREIGN KEY (vendor_id) REFERENCES vendor_list(id) ON DELETE CASCADE
);

CREATE TABLE product_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  vendor_id INTEGER DEFAULT NULL,
  category_id INTEGER DEFAULT NULL,
  name TEXT NOT NULL,
  description TEXT NOT NULL,
  price REAL NOT NULL DEFAULT 0 CHECK (price >= 0),
  image_path TEXT DEFAULT NULL,
  status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
  delete_flag INTEGER NOT NULL DEFAULT 0 CHECK (delete_flag IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL,
  FOREIGN KEY (vendor_id) REFERENCES vendor_list(id) ON DELETE SET NULL,
  FOREIGN KEY (category_id) REFERENCES category_list(id) ON DELETE CASCADE
);

CREATE TABLE cart_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  client_id INTEGER NOT NULL,
  product_id INTEGER NOT NULL,
  quantity REAL NOT NULL DEFAULT 1 CHECK (quantity > 0),
  FOREIGN KEY (client_id) REFERENCES client_list(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES product_list(id) ON DELETE CASCADE,
  UNIQUE (client_id, product_id)
);

CREATE TABLE order_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT NOT NULL UNIQUE,
  client_id INTEGER NOT NULL,
  vendor_id INTEGER NOT NULL,
  total_amount REAL NOT NULL DEFAULT 0 CHECK (total_amount >= 0),
  delivery_address TEXT NOT NULL,
  status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1, 2, 3, 4, 5)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL,
  FOREIGN KEY (client_id) REFERENCES client_list(id) ON DELETE CASCADE,
  FOREIGN KEY (vendor_id) REFERENCES vendor_list(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id INTEGER NOT NULL,
  product_id INTEGER NOT NULL,
  quantity REAL NOT NULL DEFAULT 0 CHECK (quantity > 0),
  price REAL NOT NULL DEFAULT 0 CHECK (price >= 0),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (order_id) REFERENCES order_list(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES product_list(id) ON DELETE CASCADE
);

-- Indexes
CREATE UNIQUE INDEX idx_vendor_username_active ON vendor_list(username) WHERE delete_flag = 0;
CREATE UNIQUE INDEX idx_client_email_active ON client_list(email) WHERE delete_flag = 0;
CREATE INDEX idx_vendor_shop_type ON vendor_list(shop_type_id);
CREATE INDEX idx_category_vendor ON category_list(vendor_id, delete_flag);
CREATE INDEX idx_product_vendor_cat ON product_list(vendor_id, category_id, delete_flag, status);
CREATE INDEX idx_cart_client ON cart_list(client_id);
CREATE INDEX idx_order_client ON order_list(client_id, status);
CREATE INDEX idx_order_vendor ON order_list(vendor_id, status);
CREATE INDEX idx_order_created ON order_list(date_created);
CREATE INDEX idx_order_items_order ON order_items(order_id);

-- Seed Data (bcrypt hashes, current 2026 dates)
INSERT INTO system_info (id, meta_field, meta_value) VALUES
(1, 'name', 'Multi-Vendor Online Grocery Management System'),
(2, 'short_name', 'MVOGMS'),
(3, 'logo', 'uploads/logo.png'),
(4, 'user_avatar', 'uploads/user_avatar.png'),
(5, 'cover', 'uploads/cover.png');

INSERT INTO users (id, firstname, lastname, username, password, avatar, last_login, type, date_added, date_updated) VALUES
(1, 'Administrator', 'Admin', 'admin', '$2y$10$Bc8PCjTTJ1Vj5fnOt59xt.Nr1WgRKTquqjZbTvbxffb7KaXMUbT/.', 'uploads/avatar-1.png', NULL, 1, '2026-12-01 09:00:00', NULL),
(2, 'Claire', 'Blake', 'cblake', '$2y$10$e9GhU7XqPmheAtFUo2C.D.6NopqzMB7BoBI3iHkQIVTgdkjHrrHM6', 'uploads/avatar-2.png', NULL, 2, '2026-12-05 10:30:00', NULL);

INSERT INTO shop_type_list (id, name, status, delete_flag, date_created, date_updated) VALUES
(1, 'Dry Goods & Pantry', 1, 0, '2026-12-01 09:15:00', NULL),
(2, 'Fresh Produce & Organics', 1, 0, '2026-12-01 09:16:00', NULL),
(3, 'Bakery & Beverages', 1, 0, '2026-12-01 09:17:00', NULL),
(4, 'Meat, Poultry & Dairy', 1, 0, '2026-12-01 09:18:00', NULL);

INSERT INTO vendor_list (id, code, shop_type_id, shop_name, shop_owner, contact, username, password, avatar, status, delete_flag, date_created, date_updated) VALUES
(1, '202612-00001', 1, 'FreshMart Grocery', 'Elena Alvarez', '09171234501', 'shop101', '$2y$10$fhxZqnTTytMWbdaOxMzv/.2xahqem4X8TZsjXZ/wksw4scfZC9ACu', 'uploads/vendors/1.png', 1, 0, '2026-12-02 10:00:00', NULL),
(2, '202612-00002', 2, 'GreenLeaf Organics', 'John Miller', '09171234502', 'shop102', '$2y$10$fhxZqnTTytMWbdaOxMzv/.2xahqem4X8TZsjXZ/wksw4scfZC9ACu', 'uploads/vendors/2.png', 1, 0, '2026-12-03 11:00:00', NULL);

INSERT INTO client_list (id, code, firstname, middlename, lastname, gender, contact, address, email, password, avatar, status, delete_flag, date_created, date_updated) VALUES
(1, '202612-00001', 'John', 'D', 'Smith', 'Male', '09123456789', '123 Market Street, Metro City', 'jsmith@sample.com', '$2y$10$ORHvWplDaUEUJL/jUqspVOWwq4qLNRePIEP8zHIQeDPG6OyCFV/UO', 'uploads/clients/1.png', 1, 0, '2026-12-04 14:00:00', NULL);

INSERT INTO category_list (id, vendor_id, name, description, status, delete_flag, date_created, date_updated) VALUES
(1, 1, 'Canned & Packaged Goods', 'Everyday pantry canned foods, sardines, and ready-to-cook essentials.', 1, 0, '2026-12-05 09:00:00', NULL),
(2, 1, 'Beverages', 'Refreshing sodas, juices, bottled water, and pantry drinks.', 1, 0, '2026-12-05 09:05:00', NULL),
(3, 1, 'Bakery & Bread', 'Freshly baked loaves, pastries, and daily breakfast staples.', 1, 0, '2026-12-05 09:10:00', NULL),
(4, 1, 'Rice & Dry Staples', 'Premium grains, pasta, flour, and cooking basics.', 1, 0, '2026-12-05 09:15:00', NULL),
(5, 2, 'Poultry & Meat', 'Fresh farm-sourced chicken cuts and chilled protein selections.', 1, 0, '2026-12-06 09:00:00', NULL),
(6, 2, 'Organic Juices & Drinks', 'Cold-pressed fruit juices and organic bottled refreshments.', 1, 0, '2026-12-06 09:05:00', NULL),
(7, 2, 'Fresh Vegetables', 'Locally harvested seasonal vegetables and leafy greens.', 1, 0, '2026-12-06 09:10:00', NULL);

INSERT INTO product_list (id, vendor_id, category_id, name, description, price, image_path, status, delete_flag, date_created, date_updated) VALUES
(1, 1, 4, 'Premium Jasmine Rice (25kg)', '<p>Aromatic long-grain jasmine rice sourced from trusted local farms. Ideal for everyday family meals with soft texture and clean finish.</p>', 1500.00, 'uploads/products/1.png', 1, 0, '2026-12-07 10:00:00', NULL),
(2, 1, 3, 'Classic Artisan Loaf Bread', '<p>Soft, freshly baked white sandwich loaf made daily with enriched flour and zero artificial preservatives.</p>', 85.00, 'uploads/products/2.png', 1, 0, '2026-12-07 10:15:00', NULL),
(3, 1, 2, 'Sparkling Citrus Soda (6-Pack)', '<p>Crisp citrus-flavored sparkling beverages packed in a convenient 6-can bundle for gatherings and meals.</p>', 125.00, 'uploads/products/3.png', 1, 0, '2026-12-07 10:30:00', NULL),
(4, 1, 1, 'Tomato Sauce Sardines (155g)', '<p>Wild-caught sardines simmered in rich tomato sauce. High in protein and omega-3 fatty acids.</p>', 50.00, 'uploads/products/4.png', 1, 0, '2026-12-07 10:45:00', NULL),
(5, 1, 4, 'Whole Wheat Pasta (1kg)', '<p>High-fiber whole grain durum wheat pasta that cooks al dente for hearty family sauces.</p>', 150.00, 'uploads/products/5.png', 1, 0, '2026-12-07 11:00:00', NULL),
(6, 2, 6, 'Cold-Pressed Mango Juice (500ml)', '<p>100% pure mango juice with no added sugar, cold-pressed for peak freshness and natural vitamins.</p>', 45.88, 'uploads/products/6.png', 1, 0, '2026-12-08 09:30:00', NULL),
(7, 2, 5, 'Free-Range Chicken Wings (1kg)', '<p>Fresh, trimmed free-range chicken wings ready for roasting, grilling, or air-frying.</p>', 285.99, 'uploads/products/7.png', 1, 0, '2026-12-08 09:45:00', NULL),
(8, 2, 5, 'Boneless Chicken Breast Fillet (1kg)', '<p>Lean, tender chicken breast fillets vacuum-sealed to lock in freshness and flavor.</p>', 195.75, 'uploads/products/8.png', 1, 0, '2026-12-08 10:00:00', NULL);

INSERT INTO cart_list (id, client_id, product_id, quantity) VALUES
(1, 1, 7, 2),
(2, 1, 4, 4);

INSERT INTO order_list (id, code, client_id, vendor_id, total_amount, delivery_address, status, date_created, date_updated) VALUES
(1, '202612-00001', 1, 1, 4500.00, '123 Market Street, Metro City', 4, '2026-12-15 09:56:49', '2026-12-16 14:20:00'),
(2, '202612-00002', 1, 2, 2859.90, '123 Market Street, Metro City', 0, '2026-12-26 11:15:00', NULL),
(3, '202612-00003', 1, 1, 1325.00, '123 Market Street, Metro City', 1, '2026-12-28 15:29:00', '2026-12-29 09:10:00'),
(4, '202612-00004', 1, 2, 995.61, '123 Market Street, Metro City', 2, '2026-12-30 10:05:00', '2026-12-30 11:30:00');

INSERT INTO order_items (id, order_id, product_id, quantity, price, date_created) VALUES
(1, 1, 1, 3, 1500.00, '2026-12-15 09:56:49'),
(2, 2, 7, 10, 285.99, '2026-12-26 11:15:00'),
(3, 3, 4, 5, 50.00, '2026-12-28 15:29:00'),
(4, 3, 3, 5, 125.00, '2026-12-28 15:29:00'),
(5, 3, 5, 3, 150.00, '2026-12-28 15:29:00'),
(6, 4, 6, 3, 45.88, '2026-12-30 10:05:00'),
(7, 4, 7, 3, 285.99, '2026-12-30 10:05:00');
