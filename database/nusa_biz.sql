CREATE DATABASE IF NOT EXISTS nusa_biz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nusa_biz;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS product_wastes;
DROP TABLE IF EXISTS expenses;
DROP TABLE IF EXISTS transaction_items;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('owner','cashier') NOT NULL DEFAULT 'cashier',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NULL,
  updated_at DATETIME NULL
) ENGINE=InnoDB;

CREATE TABLE products (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(60) NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  category VARCHAR(80) NULL,
  unit VARCHAR(20) NOT NULL DEFAULT 'pcs',
  cost_price BIGINT UNSIGNED NOT NULL DEFAULT 0,
  selling_price BIGINT UNSIGNED NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  min_stock INT UNSIGNED NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  INDEX idx_product_name(name),
  INDEX idx_product_stock(stock)
) ENGINE=InnoDB;

CREATE TABLE transactions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  invoice_no VARCHAR(50) NOT NULL UNIQUE,
  user_id BIGINT UNSIGNED NOT NULL,
  subtotal BIGINT UNSIGNED NOT NULL,
  discount BIGINT UNSIGNED NOT NULL DEFAULT 0,
  total BIGINT UNSIGNED NOT NULL,
  paid BIGINT UNSIGNED NOT NULL,
  change_amount BIGINT UNSIGNED NOT NULL DEFAULT 0,
  payment_method VARCHAR(30) NOT NULL DEFAULT 'cash',
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_transactions_user FOREIGN KEY(user_id) REFERENCES users(id),
  INDEX idx_transactions_date(created_at)
) ENGINE=InnoDB;

CREATE TABLE transaction_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  transaction_id BIGINT UNSIGNED NOT NULL,
  product_id BIGINT UNSIGNED NOT NULL,
  product_name VARCHAR(120) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  unit_price BIGINT UNSIGNED NOT NULL,
  unit_cost BIGINT UNSIGNED NOT NULL DEFAULT 0,
  line_total BIGINT UNSIGNED NOT NULL,
  CONSTRAINT fk_items_transaction FOREIGN KEY(transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY(product_id) REFERENCES products(id),
  INDEX idx_items_product(product_id)
) ENGINE=InnoDB;

CREATE TABLE expenses (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  description VARCHAR(180) NOT NULL,
  amount BIGINT UNSIGNED NOT NULL,
  expense_date DATE NOT NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  CONSTRAINT fk_expenses_user FOREIGN KEY(user_id) REFERENCES users(id),
  INDEX idx_expenses_date(expense_date)
) ENGINE=InnoDB;

CREATE TABLE product_wastes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  reason ENUM('rusak','kedaluwarsa','tidak_layak') NOT NULL,
  unit_cost BIGINT UNSIGNED NOT NULL DEFAULT 0,
  loss_value BIGINT UNSIGNED NOT NULL DEFAULT 0,
  notes VARCHAR(255) NULL,
  waste_date DATE NOT NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  CONSTRAINT fk_waste_product FOREIGN KEY(product_id) REFERENCES products(id),
  CONSTRAINT fk_waste_user FOREIGN KEY(user_id) REFERENCES users(id),
  INDEX idx_waste_date(waste_date)
) ENGINE=InnoDB;

-- Password demo: "password" (bcrypt). Ganti setelah instalasi.
INSERT INTO users (name, username, password_hash, role, is_active, created_at, updated_at) VALUES
('Pemilik NUSA BIZ', 'owner', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'owner', 1, NOW(), NOW()),
('Kasir NUSA BIZ', 'cashier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier', 1, NOW(), NOW());

INSERT INTO products (sku,name,category,unit,cost_price,selling_price,stock,min_stock,is_active,created_at,updated_at) VALUES
('NB-001','Kopi Susu Botol','Minuman','botol',8000,12000,35,8,1,NOW(),NOW()),
('NB-002','Keripik Pisang','Makanan','bungkus',7000,11000,22,5,1,NOW(),NOW()),
('NB-003','Totebag Kanvas','Aksesori','pcs',18000,30000,12,3,1,NOW(),NOW()),
('NB-004','Sabun Herbal','Perawatan','pcs',9000,15000,4,5,1,NOW(),NOW());

INSERT INTO expenses (user_id,description,amount,expense_date,created_at,updated_at) VALUES
(1,'Biaya kemasan',50000,CURDATE(),NOW(),NOW()),
(1,'Transport pembelian barang',30000,CURDATE(),NOW(),NOW());
