-- ============================================
-- DATABASE SCHEMA FOR 3D SHOP
-- Version: 3.0 (Complete & Updated)
-- Last Updated: 2024-12-09
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS `3dshop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `3dshop`;

-- ============================================
-- TABLE: users
-- Quản lý người dùng và phân quyền
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('user', 'admin') DEFAULT 'user',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_username` (`username`),
  KEY `idx_email` (`email`),
  KEY `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: products
-- Quản lý sản phẩm với model 3D
-- ============================================
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10, 2) NOT NULL,
  `discount` DECIMAL(5, 2) DEFAULT 0 COMMENT 'Phần trăm giảm giá (0-100)',
  `category` VARCHAR(100) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `model_3d` VARCHAR(255) DEFAULT NULL COMMENT 'Đường dẫn file model 3D (GLB/GLTF)',
  `stock` INT(11) DEFAULT 0,
  `views` INT(11) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category`),
  KEY `idx_views` (`views`),
  KEY `idx_price` (`price`),
  KEY `idx_discount` (`discount`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- TABLE: cart
-- Giỏ hàng của người dùng
-- ============================================
CREATE TABLE IF NOT EXISTS `cart` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `quantity` INT(11) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_product` (`user_id`, `product_id`),
  KEY `fk_cart_user` (`user_id`),
  KEY `fk_cart_product` (`product_id`),
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- TABLE: orders
-- Quản lý đơn hàng
-- Status flow: pending -> processing -> shipping -> completed
-- ============================================
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `total` DECIMAL(10, 2) NOT NULL,
  `status` ENUM(
    'pending',
    'processing',
    'shipping',
    'completed',
    'cancelled'
  ) DEFAULT 'pending' COMMENT 'Order status: pending=Chờ xử lý, processing=Đang xử lý, shipping=Đang giao hàng, completed=Hoàn thành, cancelled=Đã hủy',
  `address` TEXT NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL COMMENT 'Số điện thoại liên hệ',
  `note` TEXT,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_order_user` (`user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- TABLE: order_items
-- Chi tiết sản phẩm trong đơn hàng
-- ============================================
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `quantity` INT(11) NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_order_item_order` (`order_id`),
  KEY `fk_order_item_product` (`product_id`),
  CONSTRAINT `fk_order_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_item_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- TABLE: news
-- Quản lý tin tức
-- ============================================
CREATE TABLE IF NOT EXISTS `news` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `content` TEXT NOT NULL,
  `excerpt` TEXT,
  `image` VARCHAR(255) DEFAULT NULL,
  `author_id` INT(11) DEFAULT NULL,
  `views` INT(11) DEFAULT 0,
  `status` ENUM('draft', 'published') DEFAULT 'published',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_slug` (`slug`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  KEY `fk_news_author` (`author_id`),
  CONSTRAINT `fk_news_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- DEFAULT DATA
-- ============================================

-- Insert default admin user (username: admin, password: admin123)
-- Password hash được tạo bằng: password_hash('admin123', PASSWORD_DEFAULT)
-- Xóa user admin cũ nếu có (để tránh lỗi duplicate)
DELETE FROM `users` WHERE `username` = 'admin';

-- Insert admin user mới
INSERT INTO `users` (`username`, `email`, `password`, `role`)
VALUES (
    'admin',
    'admin@3dshop.com',
    '$2y$10$Wft3vvkQ.Q6AkX6vwRij0uuBOBoC0Qczl36ELcTiaBngoQRFtoDqG',
    'admin'
);

-- Lưu ý: Để thay đổi password, chạy lệnh PHP:
-- php -r "echo password_hash('your_password', PASSWORD_DEFAULT);"
-- ============================================
-- TABLE: product_reviews
-- Đánh giá sản phẩm
-- Users can review products after receiving them (order status = completed)
-- ============================================
CREATE TABLE IF NOT EXISTS `product_reviews` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `product_id` INT(11) NOT NULL,
  `user_id` INT(11) NOT NULL,
  `rating` TINYINT(1) NOT NULL CHECK (
    `rating` >= 1 AND `rating` <= 5
  ) COMMENT 'Rating from 1 to 5 stars',
  `comment` TEXT DEFAULT NULL COMMENT 'Optional review comment',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_product_review` (`user_id`, `product_id`) COMMENT 'One review per user per product',
  KEY `fk_review_product` (`product_id`),
  KEY `fk_review_user` (`user_id`),
  KEY `idx_rating` (`rating`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_review_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ============================================
-- TABLE: product_images
-- Hình ảnh sản phẩm (nhiều ảnh cho mỗi sản phẩm)
-- ============================================
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `product_id` INT(11) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL COMMENT 'Path to image file',
  `display_order` INT(11) DEFAULT 0 COMMENT 'Order to display images',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_product_image` (`product_id`),
  KEY `idx_display_order` (`display_order`),
  CONSTRAINT `fk_product_image` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- END OF DATABASE SCHEMA
-- ============================================

-- ============================================
-- THÔNG TIN PHIÊN BẢN
-- ============================================
-- Version: 3.0 (Complete & Updated)
-- Last Updated: 2024-12-09
-- 
-- FEATURES:
--   ✓ User authentication & authorization (user/admin roles)
--   ✓ Product management (with optional 3D models, discount support)
--   ✓ Shopping cart system
--   ✓ Order management (5 statuses: pending, processing, shipping, completed, cancelled)
--   ✓ Order phone contact field
--   ✓ News/Blog system
--   ✓ Product reviews & ratings (1-5 stars)
--   ✓ Multiple product images support
--   ✓ Revenue tracking
--
-- TABLES:
--   1. users - Quản lý người dùng và phân quyền
--   2. products - Quản lý sản phẩm với model 3D và giảm giá
--   3. cart - Giỏ hàng
--   4. orders - Đơn hàng (có thêm trường phone)
--   5. order_items - Chi tiết đơn hàng
--   6. news - Tin tức
--   7. product_reviews - Đánh giá sản phẩm
--   8. product_images - Hình ảnh sản phẩm
--
-- DEFAULT CREDENTIALS:
--   Username: admin
--   Password: admin123
--   Email: admin@3dshop.com
-- ============================================