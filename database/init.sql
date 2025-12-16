CREATE DATABASE IF NOT EXISTS farm_ecommerce DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE farm_ecommerce;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    user_type ENUM('user', 'farmer', 'admin') NOT NULL DEFAULT 'user',
    real_name VARCHAR(50),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status TINYINT DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS farmers (
    farmer_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    store_name VARCHAR(100) NOT NULL,
    store_description TEXT,
    business_license VARCHAR(100),
    location VARCHAR(200),
    certification_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id INT NOT NULL,
    category_id INT,
    product_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    original_price DECIMAL(10, 2),
    unit VARCHAR(20) DEFAULT '500g',
    stock INT DEFAULT 0,
    image_url VARCHAR(255),
    origin VARCHAR(100),
    shelf_life VARCHAR(50),
    specifications TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES farmers(farmer_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'shipping', 'completed', 'cancelled') DEFAULT 'pending',
    recipient_name VARCHAR(50),
    recipient_phone VARCHAR(20),
    shipping_address TEXT,
    order_note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password, email, user_type, real_name) VALUES
('admin', 'admin123', 'admin@greenfarm.com', 'admin', '系统管理员'),
('farmer1', 'farmer123', 'farmer1@greenfarm.com', 'farmer', '张三'),
('farmer2', 'farmer123', 'farmer2@greenfarm.com', 'farmer', '李四'),
('user1', 'user123', 'user1@greenfarm.com', 'user', '王五');

INSERT INTO farmers (user_id, store_name, store_description, location, certification_status) VALUES
(2, '菜禽直达旗舰店', '专注有机蔬菜种植，为您提供最新鲜的农产品', '山东寿光', 'approved'),
(3, '阳光果园', '优质水果直供，新鲜到家', '陕西洛川', 'approved');

INSERT INTO categories (category_name, description) VALUES
('水培蔬菜区', '新鲜有机蔬菜'),
('传统果蔬区', '时令新鲜水果'),
('一起拼', '一起拼肉禽');

INSERT INTO products (farmer_id, category_id, product_name, description, price, original_price, unit, stock, image_url, origin, shelf_life, specifications) VALUES
(1, 1, '有机番茄', '自然成熟，口感酸甜适中，富含维生素C和番茄红素', 18.00, 22.00, '500g/盒', 100, '../images/product-tomato.jpg', '山东寿光', '7天', '规格：500g/盒；储存：常温阴凉处或冷藏保存'),
(1, 1, '水果黄瓜', '清脆爽口，富含维生素，可直接食用', 12.00, NULL, '500g/袋', 150, '../images/product-cucumber.jpg', '江苏苏州', '5天', '规格：500g/袋；储存：冷藏保存'),
(2, 2, '红富士苹果', '果肉细腻，香甜多汁，营养丰富', 25.00, NULL, '500g/袋', 200, '../images/product-apple.jpg', '陕西洛川', '30天', '规格：500g/袋；储存：阴凉通风处'),
(2, 2, '奶油草莓', '香甜可口，果香浓郁，口感细腻', 35.00, 42.00, '500g/盒', 80, '../images/product-strawberry.jpg', '辽宁丹东', '3天', '规格：500g/盒；储存：冷藏保存'),
(1, 1, '有机生菜', '鲜嫩翠绿，营养丰富，适合沙拉', 8.00, NULL, '500g/袋', 120, '../images/product-lettuce.jpg', '江苏苏州', '3天', '规格：500g/袋；储存：冷藏保存'),
(1, 1, '农家土豆', '粉糯香甜，营养健康，适合多种烹饪', 6.00, NULL, '1000g/袋', 300, '../images/product-potato.jpg', '内蒙古', '60天', '规格：1000g/袋；储存：阴凉干燥处');

-- 1. 更新分类名称（只保留3个）
UPDATE categories SET 
    category_name = CASE 
        WHEN category_id = 1 THEN '水培蔬菜区'
        WHEN category_id = 2 THEN '传统果蔬区'
        WHEN category_id = 3 THEN '一起拼'
        ELSE category_name
    END;


-- 2. 删除多余分类
DELETE FROM categories WHERE category_id > 3;