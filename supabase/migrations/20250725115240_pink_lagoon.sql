-- Tạo database
CREATE DATABASE IF NOT EXISTS shop_khoa;
USE shop_khoa;

-- Bảng người dùng
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng danh mục sản phẩm
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng sản phẩm
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    stock_quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Bảng giỏ hàng
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Bảng đơn hàng
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Bảng chi tiết đơn hàng
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Bảng liên hệ
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Thêm dữ liệu mẫu cho categories
INSERT INTO categories (name, description) VALUES
('Nhẫn', 'Các loại nhẫn trang sức'),
('Vòng tay', 'Vòng tay và lắc tay'),
('Vòng cổ', 'Dây chuyền và vòng cổ'),
('Đá quý', 'Các loại đá quý và đá phong thủy'),
('Bông tai', 'Khuyên tai và bông tai');

-- Thêm dữ liệu mẫu cho products
-- Danh mục 1: Nhẫn
INSERT INTO products (name, description, price, image, category_id, stock_quantity) VALUES
('Nhẫn kim cương', 'Nhẫn kim cương sang trọng', 5000000, 'ring1.jpg', 1, 10),
('Nhẫn vàng 24k', 'Nhẫn vàng nguyên chất 24k', 4500000, 'ring2.jpg', 1, 8),
('Nhẫn bạc đính đá', 'Nhẫn bạc đính đá Swarovski', 900000, 'ring3.jpg', 1, 20),
('Nhẫn cưới đôi', 'Cặp nhẫn cưới vàng trắng', 7500000, 'ring4.jpg', 1, 5);

-- Danh mục 2: Vòng tay
INSERT INTO products (name, description, price, image, category_id, stock_quantity) VALUES
('Vòng tay vàng', 'Vòng tay vàng 18k', 3000000, 'bracelet1.jpg', 2, 15),
('Vòng tay ngọc bích', 'Vòng tay đá ngọc bích tự nhiên', 2800000, 'bracelet2.jpg', 2, 10),
('Lắc tay bạc', 'Lắc tay bạc nữ tinh tế', 850000, 'bracelet3.jpg', 2, 25),
('Vòng tay charm', 'Vòng tay charm phong cách châu Âu', 1500000, 'bracelet4.jpg', 2, 12);

-- Danh mục 3: Vòng cổ
INSERT INTO products (name, description, price, image, category_id, stock_quantity) VALUES
('Dây chuyền bạc', 'Dây chuyền bạc 925', 800000, 'necklace1.jpg', 3, 20),
('Vòng cổ vàng trắng', 'Vòng cổ vàng trắng đính đá', 3500000, 'necklace2.jpg', 3, 6),
('Dây chuyền mặt trái tim', 'Dây chuyền bạc mặt trái tim', 950000, 'necklace3.jpg', 3, 18),
('Chuỗi ngọc trai', 'Chuỗi vòng cổ ngọc trai cao cấp', 4200000, 'necklace4.jpg', 3, 4);

-- Danh mục 4: Đá quý
INSERT INTO products (name, description, price, image, category_id, stock_quantity) VALUES
('Đá ruby', 'Đá ruby tự nhiên', 2500000, 'ruby1.jpg', 4, 5),
('Đá sapphire xanh', 'Đá sapphire xanh lam', 2700000, 'ruby2.jpg', 4, 6),
('Đá thạch anh tím', 'Thạch anh tím phong thủy', 1200000, 'ruby3.jpg', 4, 15),
('Đá mắt hổ', 'Đá mắt hổ năng lượng dương', 950000, 'ruby4.jpg', 4, 10);

-- Danh mục 5: Bông tai
INSERT INTO products (name, description, price, image, category_id, stock_quantity) VALUES
('Bông tai ngọc trai', 'Bông tai ngọc trai Akoya', 1200000, 'earring1.jpg', 5, 12),
('Bông tai bạc', 'Bông tai bạc hình sao', 750000, 'earring2.jpg', 5, 18),
('Khuyên tai vàng', 'Khuyên tai vàng 18k nhỏ gọn', 1600000, 'earring3.jpg', 5, 10),
('Bông tai đá zircon', 'Bông tai đính đá zircon sáng bóng', 1100000, 'earring4.jpg', 5, 14);
