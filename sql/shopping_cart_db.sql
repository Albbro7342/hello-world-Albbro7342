-- ============================================================
-- SDC310L Course Project - Online Shopping Cart
-- Student: Albert Brown (albbro7342)
-- Database: shopping_cart_db
-- Import this file in phpMyAdmin (Import tab) or run it in the SQL tab.
-- ============================================================

DROP DATABASE IF EXISTS shopping_cart_db;
CREATE DATABASE shopping_cart_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE shopping_cart_db;

-- ------------------------------------------------------------
-- products: every item for sale in the store
-- ------------------------------------------------------------
CREATE TABLE products (
  product_id   INT            NOT NULL AUTO_INCREMENT,
  name         VARCHAR(100)   NOT NULL,
  description  VARCHAR(500),
  price        DECIMAL(10,2)  NOT NULL,
  image_file   VARCHAR(255),
  PRIMARY KEY (product_id),
  CONSTRAINT chk_price CHECK (price > 0)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- customers: people who own a cart (one default customer for now)
-- ------------------------------------------------------------
CREATE TABLE customers (
  customer_id  INT           NOT NULL AUTO_INCREMENT,
  first_name   VARCHAR(50)   NOT NULL,
  last_name    VARCHAR(50)   NOT NULL,
  email        VARCHAR(100),
  PRIMARY KEY (customer_id),
  UNIQUE KEY uq_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- cart_items: the items in each customer's cart
-- ------------------------------------------------------------
CREATE TABLE cart_items (
  cart_item_id INT       NOT NULL AUTO_INCREMENT,
  customer_id  INT       NOT NULL,
  product_id   INT       NOT NULL,
  quantity     INT       NOT NULL,
  date_added   DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (cart_item_id),
  UNIQUE KEY uq_customer_product (customer_id, product_id),
  CONSTRAINT fk_cart_customer FOREIGN KEY (customer_id)
    REFERENCES customers (customer_id) ON DELETE CASCADE,
  CONSTRAINT fk_cart_product FOREIGN KEY (product_id)
    REFERENCES products (product_id) ON DELETE RESTRICT,
  CONSTRAINT chk_quantity CHECK (quantity >= 1)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Sample data
-- ------------------------------------------------------------
INSERT INTO customers (customer_id, first_name, last_name, email) VALUES
(1, 'Guest', 'Customer', 'guest@example.com');

INSERT INTO products (name, description, price, image_file) VALUES
('Full Face Motorcycle Helmet', 'DOT approved full face helmet with a clear visor and padded liner.', 189.99, 'helmet.svg'),
('Leather Riding Jacket', 'Black leather jacket with armor in the shoulders and elbows.', 249.99, 'jacket.svg'),
('Riding Gloves', 'Leather gloves with knuckle protection and touchscreen fingertips.', 39.99, 'gloves.svg'),
('Motorcycle Chain Lube', 'Spray lube that keeps your chain clean and quiet. 13 oz can.', 14.99, 'chain-lube.svg'),
('Synthetic Motor Oil 5W-30', 'Full synthetic motor oil for cars. 5 quart jug.', 32.99, 'motor-oil.svg'),
('Car Wash and Wax Kit', 'Soap, wax, wash mitt and two microfiber towels.', 29.99, 'wash-kit.svg'),
('LED Headlight Bulbs', 'Pair of bright white LED bulbs. Plug and play install.', 49.99, 'headlight.svg'),
('Tire Pressure Gauge', 'Digital gauge that reads up to 150 PSI with a lit screen.', 12.99, 'tire-gauge.svg'),
('Floor Jack 3 Ton', 'Low profile steel floor jack with a quick lift pedal.', 129.99, 'floor-jack.svg'),
('Socket Set 40 Piece', 'Metric and SAE sockets with a ratchet and a hard case.', 44.99, 'socket-set.svg'),
('Motorcycle Cover', 'Waterproof cover with a lock hole and heat shield.', 59.99, 'bike-cover.svg'),
('Battery Tender', '12V smart charger that keeps your battery ready all season.', 34.99, 'battery-tender.svg');

-- ------------------------------------------------------------
-- App database user (see Requirements: Database Connection/Security)
-- Change the password before using this anywhere but your own PC.
-- ------------------------------------------------------------
DROP USER IF EXISTS 'cart_user'@'localhost';
CREATE USER 'cart_user'@'localhost' IDENTIFIED BY 'Cart#Pass2026';
GRANT SELECT, INSERT, UPDATE, DELETE ON shopping_cart_db.* TO 'cart_user'@'localhost';
FLUSH PRIVILEGES;
