-- schema.sql
-- Create database (change name if you like)
CREATE DATABASE IF NOT EXISTS mini_shop
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;
USE mini_shop;

-- USERS: customers + admins
CREATE TABLE users (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name            VARCHAR(100)        NOT NULL,
  email           VARCHAR(191)        NOT NULL UNIQUE,
  password_hash   VARCHAR(255)        NOT NULL,
  role            ENUM('user','admin') NOT NULL DEFAULT 'user',
  is_active       TINYINT(1)          NOT NULL DEFAULT 1,
  created_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- CATEGORIES: optional, can be NULL on product
CREATE TABLE categories (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name            VARCHAR(120)        NOT NULL,
  slug            VARCHAR(160)        NOT NULL UNIQUE,
  description     TEXT                NULL,
  is_active       TINYINT(1)          NOT NULL DEFAULT 1,
  created_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- PRODUCTS
CREATE TABLE products (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id     BIGINT UNSIGNED NULL,
  name            VARCHAR(160)        NOT NULL,
  slug            VARCHAR(200)        NOT NULL UNIQUE,
  description     TEXT                NULL,
  price           DECIMAL(10,2)       NOT NULL DEFAULT 0.00,
  stock           INT UNSIGNED        NOT NULL DEFAULT 0,
  image           VARCHAR(255)        NULL, -- primary image path
  is_active       TINYINT(1)          NOT NULL DEFAULT 1,
  created_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category
    FOREIGN KEY (category_id) REFERENCES categories(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- OPTIONAL: multiple images per product
CREATE TABLE product_images (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id      BIGINT UNSIGNED     NOT NULL,
  path            VARCHAR(255)        NOT NULL,
  is_primary      TINYINT(1)          NOT NULL DEFAULT 0,
  created_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_product_images_product
    FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- FAVORITES / WISHLIST (requires login)
CREATE TABLE favorites (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id         BIGINT UNSIGNED     NOT NULL,
  product_id      BIGINT UNSIGNED     NOT NULL,
  created_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_user_product (user_id, product_id),
  CONSTRAINT fk_favorites_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_favorites_product
    FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ORDERS: snapshot shipping & totals
CREATE TABLE orders (
  id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id               BIGINT UNSIGNED NOT NULL,
  order_number          VARCHAR(32)     NOT NULL UNIQUE, -- e.g. MS-2025-00001
  status                ENUM('pending','paid','shipped','completed','cancelled')
                        NOT NULL DEFAULT 'pending',
  subtotal              DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  shipping_fee          DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  total                 DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  payment_method        ENUM('demo','cod') NOT NULL DEFAULT 'demo',

  -- shipping snapshot
  shipping_fullname     VARCHAR(160)    NOT NULL,
  shipping_phone        VARCHAR(40)     NOT NULL,
  shipping_address1     VARCHAR(255)    NOT NULL,
  shipping_city         VARCHAR(120)    NOT NULL,
  shipping_state        VARCHAR(120)    NOT NULL,
  shipping_postal_code  VARCHAR(40)     NULL,
  shipping_country      VARCHAR(120)    NOT NULL,

  notes                 TEXT            NULL,

  created_at            TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at            TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ORDER ITEMS
CREATE TABLE order_items (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id        BIGINT UNSIGNED NOT NULL,
  product_id      BIGINT UNSIGNED NOT NULL,
  unit_price      DECIMAL(10,2)   NOT NULL, -- captured at order time
  quantity        INT UNSIGNED    NOT NULL DEFAULT 1,
  CONSTRAINT fk_order_items_order
    FOREIGN KEY (order_id) REFERENCES orders(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product
    FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Useful indexes (performance)
CREATE INDEX idx_products_active ON products (is_active, stock);
CREATE INDEX idx_orders_user_status ON orders (user_id, status, created_at);
