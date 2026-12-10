-- AURUM Luxe Cosmetics & Jewelry - Database Schema
-- Run this SQL file in your MySQL/phpMyAdmin

CREATE DATABASE IF NOT EXISTS aurum_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aurum_db;

-- ============================================================
-- PRODUCTS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category ENUM('Makeup', 'Jewelry') NOT NULL,
    image_url TEXT,
    stock INT DEFAULT 100,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- ORDERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_address TEXT NOT NULL,
    work_phone VARCHAR(20),
    cell_phone VARCHAR(20) NOT NULL,
    date_of_birth DATE,
    category VARCHAR(100),
    quantity INT DEFAULT 1,
    remarks TEXT,
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- ORDER ITEMS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- ============================================================
-- CONTACT MESSAGES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- CUSTOMERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- ADMIN USERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- INSERT DEFAULT PRODUCTS
-- ============================================================
INSERT INTO products (name, description, price, category, image_url) VALUES
('Lipstick', 'Long-lasting matte finish.', 15.00, 'Makeup', 'https://static.vecteezy.com/system/resources/thumbnails/026/704/479/small/red-lipstick-on-dark-background-generative-ai-photo.jpg'),
('Gold Earrings', 'Elegant design for parties.', 45.00, 'Jewelry', 'https://ameera.com.pk/wp-content/uploads/2022/07/AE-005.webp'),
('Foundation', 'Smooth coverage for all skin types.', 25.00, 'Makeup', 'https://www.urbanbeauty.pk/cdn/shop/files/Miss_Rose_Matte_Wear_Liquid_Foundation_470x.jpg?v=1760019395'),
('Silver Necklace', 'Minimalist style with charm.', 60.00, 'Jewelry', 'https://razajewellers.pk/wp-content/uploads/2024/08/4.1-3.jpg'),
('Eyeshadow Palette', '12 vibrant shades palette.', 30.00, 'Makeup', 'https://apackaginggroup.com/cdn/shop/articles/431946088_722196796752321_2729018183388477929_n_d56e4142-27f9-40a4-9920-1cb2b60d3a18_800x.jpg?v=1730305814'),
('Diamond Bracelet', 'Luxury piece for special occasions.', 120.00, 'Jewelry', 'https://limelightdiamonds.com/cdn/shop/files/DBR000305_W3.jpg?v=1755760222&width=600'),
('Blush Powder', 'Soft glow for natural look.', 18.00, 'Makeup', 'https://m.media-amazon.com/images/I/916dHALgdBL._AC_UF1000,1000_QL80_.jpg'),
('Gold Ring', 'Classic and timeless design.', 70.00, 'Jewelry', 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=500&h=500&fit=crop'),
('Mascara', 'Volume & length for lashes.', 20.00, 'Makeup', 'https://www.colorshow.pk/cdn/shop/files/CT-48509_4ff8b0ef-33a1-4394-bf8c-3027a60bf055.jpg?v=1759232364'),
('Gold Pendant', 'Elegant daily wear piece.', 55.00, 'Jewelry', 'https://www.wallacebishop.com.au/cdn/shop/files/0-50ct-tw-dancing-diamond-halo-pendant-and-chain-in-18ct-yellow-gold-wallace-bishop-2.png?v=1689671824&width=1080'),
('Compact Powder', 'Smooth and matte finish.', 22.00, 'Makeup', 'https://conaturalintl.com/cdn/shop/files/04_15ed4728-6e97-4281-8090-a1439857d239.jpg?v=1757507455'),
('Gold Anklet', 'Trendy and stylish accessory.', 35.00, 'Jewelry', 'https://www.sasitrends.com/cdn/shop/files/1178G-traditional-one-gram-micro-gold-plated-anklets-front-view-sasitrends.jpg?v=1728130930');

-- ============================================================
-- INSERT DEFAULT ADMIN USER
-- Password: admin123 (bcrypt hashed)
-- ============================================================
INSERT INTO admin_users (username, password, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@aurum.com');
-- Default password is: password
-- To use admin123, update this hash in PHP after setup

