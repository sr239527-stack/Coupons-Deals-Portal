CREATE DATABASE IF NOT EXISTS coupons_deals_portal
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE coupons_deals_portal;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    icon VARCHAR(20) DEFAULT '🏷️',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS coupons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    category_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    store_name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    coupon_code VARCHAR(80) NULL,
    discount_percent TINYINT UNSIGNED NOT NULL,
    expiry_date DATE NULL,
    terms TEXT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_coupon_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_coupon_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS redemptions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    coupon_id INT UNSIGNED NOT NULL,
    redeemed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_coupon (user_id, coupon_id),
    CONSTRAINT fk_redemption_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_redemption_coupon FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (name, icon) VALUES
('Fashion','👕'),('Electronics','🎧'),('Food & Dining','🍔'),
('Travel','✈️'),('Beauty','✨'),('Home & Living','🏡');

-- Sample coupons are inserted as approved so the portal has visible deals on first run.
INSERT INTO coupons (user_id,category_id,title,store_name,description,coupon_code,discount_percent,expiry_date,terms,status)
SELECT NULL, id, 'Extra 20% off selected styles', 'Style Street',
       'Save on selected clothing and accessories with this sample fashion offer.',
       'STYLE20', 20, DATE_ADD(CURDATE(), INTERVAL 45 DAY),
       'Sample project offer. Check store terms before use.', 'approved'
FROM categories WHERE name='Fashion'
AND NOT EXISTS (SELECT 1 FROM coupons WHERE title='Extra 20% off selected styles');

INSERT INTO coupons (user_id,category_id,title,store_name,description,coupon_code,discount_percent,expiry_date,terms,status)
SELECT NULL, id, 'Save 15% on audio accessories', 'Tech Corner',
       'A sample discount on selected headphones and audio accessories.',
       'AUDIO15', 15, DATE_ADD(CURDATE(), INTERVAL 30 DAY),
       'Sample project offer. Availability may vary.', 'approved'
FROM categories WHERE name='Electronics'
AND NOT EXISTS (SELECT 1 FROM coupons WHERE title='Save 15% on audio accessories');

INSERT INTO coupons (user_id,category_id,title,store_name,description,coupon_code,discount_percent,expiry_date,terms,status)
SELECT NULL, id, 'Weekend meal offer', 'Food Hub',
       'Enjoy a sample weekend saving on selected menu items.',
       'MEAL10', 10, DATE_ADD(CURDATE(), INTERVAL 20 DAY),
       'Sample project offer. Valid on selected items.', 'approved'
FROM categories WHERE name='Food & Dining'
AND NOT EXISTS (SELECT 1 FROM coupons WHERE title='Weekend meal offer');
