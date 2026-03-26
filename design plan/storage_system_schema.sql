-- ============================================================
--  SMALL BUSINESS STORAGE MANAGEMENT SYSTEM
--  Full Database Schema
--  Engine: MySQL 8.0+  |  Charset: utf8mb4
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- ────────────────────────────────────────────────────────────
-- DATABASE
-- ────────────────────────────────────────────────────────────
CREATE DATABASE IF NOT EXISTS `storage_system`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `storage_system`;


-- ============================================================
-- 1. USERS
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id`             INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `name`           VARCHAR(100)     NOT NULL,
  `email`          VARCHAR(150)     NOT NULL,
  `password_hash`  VARCHAR(255)     NOT NULL,
  `role`           ENUM('admin','manager','cashier','viewer')
                                    NOT NULL DEFAULT 'cashier',
  `phone`          VARCHAR(30)               DEFAULT NULL,
  `avatar`         VARCHAR(255)              DEFAULT NULL,
  `is_active`      TINYINT(1)       NOT NULL DEFAULT 1,
  `last_login`     TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at`     TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                             ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='System users and their roles';


-- ============================================================
-- 2. CATEGORIES
-- ============================================================
CREATE TABLE IF NOT EXISTS `categories` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100)  NOT NULL,
  `description` VARCHAR(255)           DEFAULT NULL,
  `parent_id`   INT UNSIGNED           DEFAULT NULL
                COMMENT 'NULL = top-level category',
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_name` (`name`),
  KEY `idx_categories_parent` (`parent_id`),
  CONSTRAINT `fk_categories_parent`
    FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Product categories with optional hierarchy';


-- ============================================================
-- 3. SUPPLIERS
-- ============================================================
CREATE TABLE IF NOT EXISTS `suppliers` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `company_name`  VARCHAR(150)  NOT NULL,
  `contact_name`  VARCHAR(100)           DEFAULT NULL,
  `phone`         VARCHAR(30)            DEFAULT NULL,
  `email`         VARCHAR(150)           DEFAULT NULL,
  `address`       TEXT                   DEFAULT NULL,
  `city`          VARCHAR(80)            DEFAULT NULL,
  `country`       VARCHAR(80)            DEFAULT NULL,
  `tax_number`    VARCHAR(60)            DEFAULT NULL,
  `notes`         TEXT                   DEFAULT NULL,
  `is_active`     TINYINT(1)   NOT NULL  DEFAULT 1,
  `created_at`    TIMESTAMP    NOT NULL  DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP    NOT NULL  DEFAULT CURRENT_TIMESTAMP
                                         ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_suppliers_company` (`company_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Product suppliers / vendors';


-- ============================================================
-- 4. PRODUCTS
-- ============================================================
CREATE TABLE IF NOT EXISTS `products` (
  `id`               INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  `sku`              VARCHAR(60)       NOT NULL  COMMENT 'Unique stock-keeping unit',
  `barcode`          VARCHAR(60)                DEFAULT NULL,
  `name`             VARCHAR(200)      NOT NULL,
  `description`      TEXT                       DEFAULT NULL,
  `category_id`      INT UNSIGNED               DEFAULT NULL,
  `supplier_id`      INT UNSIGNED               DEFAULT NULL,
  `unit`             VARCHAR(30)       NOT NULL  DEFAULT 'piece'
                     COMMENT 'e.g. piece, kg, litre, box',
  `purchase_price`   DECIMAL(12,2)     NOT NULL  DEFAULT 0.00,
  `selling_price`    DECIMAL(12,2)     NOT NULL  DEFAULT 0.00,
  `stock_quantity`   INT               NOT NULL  DEFAULT 0,
  `low_stock_alert`  INT               NOT NULL  DEFAULT 5,
  `image_path`       VARCHAR(255)               DEFAULT NULL,
  `tax_rate`         DECIMAL(5,2)      NOT NULL  DEFAULT 0.00
                     COMMENT 'Percentage e.g. 14.00',
  `is_active`        TINYINT(1)        NOT NULL  DEFAULT 1,
  `created_at`       TIMESTAMP         NOT NULL  DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP         NOT NULL  DEFAULT CURRENT_TIMESTAMP
                                                 ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_sku`     (`sku`),
  UNIQUE KEY `uq_products_barcode` (`barcode`),
  KEY `idx_products_category`  (`category_id`),
  KEY `idx_products_supplier`  (`supplier_id`),
  KEY `idx_products_active`    (`is_active`),
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_products_supplier`
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Main product / inventory table';


-- ============================================================
-- 5. CUSTOMERS
-- ============================================================
CREATE TABLE IF NOT EXISTS `customers` (
  `id`              INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `name`            VARCHAR(150)   NOT NULL,
  `phone`           VARCHAR(30)             DEFAULT NULL,
  `email`           VARCHAR(150)            DEFAULT NULL,
  `address`         TEXT                    DEFAULT NULL,
  `city`            VARCHAR(80)             DEFAULT NULL,
  `tax_number`      VARCHAR(60)             DEFAULT NULL,
  `credit_balance`  DECIMAL(12,2)  NOT NULL DEFAULT 0.00
                    COMMENT 'Positive = they owe us, Negative = we owe them',
  `notes`           TEXT                    DEFAULT NULL,
  `is_active`       TINYINT(1)     NOT NULL DEFAULT 1,
  `created_at`      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
                                            ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_customers_name`  (`name`),
  KEY `idx_customers_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Customers / buyers';


-- ============================================================
-- 6. SALES  (invoice header)
-- ============================================================
CREATE TABLE IF NOT EXISTS `sales` (
  `id`              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `invoice_number`  VARCHAR(40)   NOT NULL,
  `customer_id`     INT UNSIGNED           DEFAULT NULL
                    COMMENT 'NULL = walk-in / guest sale',
  `user_id`         INT UNSIGNED  NOT NULL COMMENT 'Cashier who made the sale',
  `subtotal`        DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `discount_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount`      DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total`           DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `amount_paid`     DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `change_due`      DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `payment_method`  ENUM('cash','card','transfer','credit','mixed')
                                  NOT NULL DEFAULT 'cash',
  `status`          ENUM('completed','refunded','partial','void')
                                  NOT NULL DEFAULT 'completed',
  `notes`           TEXT                   DEFAULT NULL,
  `sale_date`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
                                           ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sales_invoice`    (`invoice_number`),
  KEY `idx_sales_customer`         (`customer_id`),
  KEY `idx_sales_user`             (`user_id`),
  KEY `idx_sales_date`             (`sale_date`),
  KEY `idx_sales_status`           (`status`),
  CONSTRAINT `fk_sales_customer`
    FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Sales invoice headers';


-- ============================================================
-- 7. SALE_ITEMS  (invoice lines)
-- ============================================================
CREATE TABLE IF NOT EXISTS `sale_items` (
  `id`            INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `sale_id`       INT UNSIGNED   NOT NULL,
  `product_id`    INT UNSIGNED   NOT NULL,
  `product_name`  VARCHAR(200)   NOT NULL COMMENT 'Snapshot at time of sale',
  `sku`           VARCHAR(60)    NOT NULL COMMENT 'Snapshot at time of sale',
  `quantity`      DECIMAL(10,3)  NOT NULL DEFAULT 1.000,
  `unit_price`    DECIMAL(12,2)  NOT NULL,
  `discount_pct`  DECIMAL(5,2)   NOT NULL DEFAULT 0.00,
  `tax_rate`      DECIMAL(5,2)   NOT NULL DEFAULT 0.00,
  `total`         DECIMAL(12,2)  NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_sale_items_sale`    (`sale_id`),
  KEY `idx_sale_items_product` (`product_id`),
  CONSTRAINT `fk_sale_items_sale`
    FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sale_items_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Individual line items for each sale';


-- ============================================================
-- 8. PURCHASES  (purchase order header)
-- ============================================================
CREATE TABLE IF NOT EXISTS `purchases` (
  `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `po_number`      VARCHAR(40)   NOT NULL COMMENT 'Purchase order number',
  `supplier_id`    INT UNSIGNED           DEFAULT NULL,
  `user_id`        INT UNSIGNED  NOT NULL COMMENT 'Who created the PO',
  `subtotal`       DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount`     DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `shipping_cost`  DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_cost`     DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `status`         ENUM('draft','ordered','partial','received','cancelled')
                                 NOT NULL DEFAULT 'draft',
  `expected_date`  DATE                   DEFAULT NULL,
  `received_date`  DATE                   DEFAULT NULL,
  `notes`          TEXT                   DEFAULT NULL,
  `purchase_date`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
                                          ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_purchases_po`  (`po_number`),
  KEY `idx_purchases_supplier`  (`supplier_id`),
  KEY `idx_purchases_user`      (`user_id`),
  KEY `idx_purchases_status`    (`status`),
  KEY `idx_purchases_date`      (`purchase_date`),
  CONSTRAINT `fk_purchases_supplier`
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_purchases_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Purchase order headers';


-- ============================================================
-- 9. PURCHASE_ITEMS  (purchase order lines)
-- ============================================================
CREATE TABLE IF NOT EXISTS `purchase_items` (
  `id`            INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `purchase_id`   INT UNSIGNED   NOT NULL,
  `product_id`    INT UNSIGNED   NOT NULL,
  `product_name`  VARCHAR(200)   NOT NULL COMMENT 'Snapshot',
  `quantity`      DECIMAL(10,3)  NOT NULL DEFAULT 1.000,
  `unit_cost`     DECIMAL(12,2)  NOT NULL,
  `received_qty`  DECIMAL(10,3)  NOT NULL DEFAULT 0.000,
  `total`         DECIMAL(12,2)  NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_purchase_items_purchase` (`purchase_id`),
  KEY `idx_purchase_items_product`  (`product_id`),
  CONSTRAINT `fk_purchase_items_purchase`
    FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_purchase_items_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Individual line items for each purchase order';


-- ============================================================
-- 10. STOCK_MOVEMENTS
-- ============================================================
CREATE TABLE IF NOT EXISTS `stock_movements` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `product_id`  INT UNSIGNED  NOT NULL,
  `user_id`     INT UNSIGNED  NOT NULL,
  `type`        ENUM(
                  'sale',           -- stock reduced by sale
                  'purchase',       -- stock added by purchase
                  'adjustment_in',  -- manual increase
                  'adjustment_out', -- manual decrease
                  'return_in',      -- customer return
                  'return_out',     -- return to supplier
                  'transfer_in',
                  'transfer_out',
                  'initial'         -- opening stock
                ) NOT NULL,
  `quantity`    DECIMAL(10,3) NOT NULL COMMENT 'Always positive; type sets direction',
  `before_qty`  DECIMAL(10,3) NOT NULL DEFAULT 0.000,
  `after_qty`   DECIMAL(10,3) NOT NULL DEFAULT 0.000,
  `reference`   VARCHAR(80)            DEFAULT NULL
                COMMENT 'invoice_number or po_number',
  `reason`      VARCHAR(255)           DEFAULT NULL,
  `moved_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_stock_product`   (`product_id`),
  KEY `idx_stock_user`      (`user_id`),
  KEY `idx_stock_type`      (`type`),
  KEY `idx_stock_moved_at`  (`moved_at`),
  CONSTRAINT `fk_stock_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
    ON UPDATE CASCADE,
  CONSTRAINT `fk_stock_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Full audit trail of every stock change';


-- ============================================================
-- 11. EXPENSES
-- ============================================================
CREATE TABLE IF NOT EXISTS `expenses` (
  `id`            INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `title`         VARCHAR(200)   NOT NULL,
  `amount`        DECIMAL(12,2)  NOT NULL,
  `category`      VARCHAR(100)            DEFAULT NULL
                  COMMENT 'e.g. Rent, Utilities, Salaries, Transport',
  `payment_method` ENUM('cash','card','transfer') NOT NULL DEFAULT 'cash',
  `user_id`       INT UNSIGNED   NOT NULL,
  `receipt_path`  VARCHAR(255)            DEFAULT NULL,
  `notes`         TEXT                    DEFAULT NULL,
  `expense_date`  DATE           NOT NULL,
  `created_at`    TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_expenses_user`     (`user_id`),
  KEY `idx_expenses_date`     (`expense_date`),
  KEY `idx_expenses_category` (`category`),
  CONSTRAINT `fk_expenses_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Business expenses tracker';


-- ============================================================
-- 12. ACTIVITY_LOG
-- ============================================================
CREATE TABLE IF NOT EXISTS `activity_log` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT UNSIGNED             DEFAULT NULL,
  `action`      VARCHAR(100)    NOT NULL
                COMMENT 'e.g. product.created, sale.voided',
  `model`       VARCHAR(60)              DEFAULT NULL
                COMMENT 'Table/entity affected',
  `model_id`    INT UNSIGNED             DEFAULT NULL,
  `description` TEXT                     DEFAULT NULL,
  `ip_address`  VARCHAR(45)              DEFAULT NULL,
  `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_log_user`       (`user_id`),
  KEY `idx_log_action`     (`action`),
  KEY `idx_log_model`      (`model`, `model_id`),
  KEY `idx_log_created_at` (`created_at`),
  CONSTRAINT `fk_log_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Audit log for all user actions';


-- ============================================================
-- 13. SETTINGS
-- ============================================================
CREATE TABLE IF NOT EXISTS `settings` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `key`         VARCHAR(100)  NOT NULL,
  `value`       TEXT                   DEFAULT NULL,
  `group`       VARCHAR(60)            DEFAULT 'general',
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
                                       ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settings_key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Key-value store for system configuration';


-- ============================================================
-- DEFAULT DATA
-- ============================================================

-- Default admin user  (password: admin123 — change immediately)
INSERT INTO `users` (`name`, `email`, `password_hash`, `role`) VALUES
('Administrator', 'admin@store.com',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin');

-- Default categories
INSERT INTO `categories` (`name`, `description`) VALUES
('Electronics',   'Electronic devices and accessories'),
('Clothing',      'Garments and apparel'),
('Food & Drinks', 'Consumable products'),
('Office Supplies','Stationery and office items'),
('Spare Parts',   'Mechanical and hardware parts');

-- Default settings
INSERT INTO `settings` (`key`, `value`, `group`) VALUES
('store_name',        'My Store',           'general'),
('store_phone',       '',                   'general'),
('store_email',       '',                   'general'),
('store_address',     '',                   'general'),
('store_logo',        '',                   'general'),
('currency_symbol',   '$',                  'general'),
('currency_code',     'USD',                'general'),
('tax_rate_default',  '0.00',               'tax'),
('invoice_prefix',    'INV-',               'invoices'),
('po_prefix',         'PO-',                'invoices'),
('receipt_footer',    'Thank you for your business!', 'invoices'),
('low_stock_notify',  '1',                  'notifications'),
('timezone',          'Africa/Cairo',        'system');


-- ============================================================
-- USEFUL VIEWS
-- ============================================================

-- Current stock value per product
CREATE OR REPLACE VIEW `v_stock_value` AS
SELECT
  p.id,
  p.sku,
  p.name,
  p.stock_quantity,
  p.purchase_price,
  p.selling_price,
  ROUND(p.stock_quantity * p.purchase_price, 2) AS stock_cost_value,
  ROUND(p.stock_quantity * p.selling_price, 2)  AS stock_retail_value,
  c.name AS category_name,
  s.company_name AS supplier_name
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
LEFT JOIN suppliers  s ON p.supplier_id = s.id
WHERE p.is_active = 1;


-- Products below low-stock threshold
CREATE OR REPLACE VIEW `v_low_stock` AS
SELECT
  id, sku, name,
  stock_quantity,
  low_stock_alert,
  (low_stock_alert - stock_quantity) AS shortage
FROM products
WHERE is_active = 1
  AND stock_quantity <= low_stock_alert
ORDER BY shortage DESC;


-- Daily sales summary
CREATE OR REPLACE VIEW `v_sales_daily` AS
SELECT
  DATE(sale_date)           AS sale_day,
  COUNT(*)                  AS total_invoices,
  SUM(subtotal)             AS total_subtotal,
  SUM(discount_amount)      AS total_discounts,
  SUM(tax_amount)           AS total_tax,
  SUM(total)                AS total_revenue
FROM sales
WHERE status = 'completed'
GROUP BY DATE(sale_date)
ORDER BY sale_day DESC;


-- Monthly profit summary
CREATE OR REPLACE VIEW `v_profit_monthly` AS
SELECT
  DATE_FORMAT(s.sale_date, '%Y-%m')  AS month,
  SUM(s.total)                        AS total_revenue,
  SUM(si.quantity * p.purchase_price) AS total_cost,
  SUM(s.total)
    - SUM(si.quantity * p.purchase_price) AS gross_profit
FROM sales s
JOIN sale_items si ON si.sale_id    = s.id
JOIN products   p  ON p.id          = si.product_id
WHERE s.status = 'completed'
GROUP BY DATE_FORMAT(s.sale_date, '%Y-%m')
ORDER BY month DESC;


SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- END OF SCHEMA
-- ============================================================
