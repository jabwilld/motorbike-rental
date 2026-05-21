CREATE DATABASE IF NOT EXISTS motor_rental_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE motor_rental_db;
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- Xóa các bảng nếu đã tồn tại để tránh xung đột khóa ngoại khi chạy lại file
DROP TABLE IF EXISTS rentals;
DROP TABLE IF EXISTS motorbikes;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS users;

-- 1. Bảng Loại xe (Categories)
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Bảng Danh sách xe máy (Motorbikes)
CREATE TABLE motorbikes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    license_plate VARCHAR(20) NOT NULL UNIQUE,
    brand VARCHAR(50),
    price_per_day DECIMAL(10, 2) NOT NULL,
    status ENUM('available', 'rented', 'maintenance') DEFAULT 'available',
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- 3. Bảng Khách hàng (Customers)
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100),
    identity_card VARCHAR(20) NOT NULL UNIQUE,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Bảng Hợp đồng thuê xe (Rentals)
CREATE TABLE rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    motorbike_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'active', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (motorbike_id) REFERENCES motorbikes(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- 5. Bảng Quản trị viên và Nhân viên (Users)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================================
-- DỮ LIỆU MẪU (SEED DATA)
-- =========================================================

-- 1. Dữ liệu bảng Loại xe (Categories)
INSERT INTO categories (id, name, description) VALUES
(1, 'Xe tay ga', 'Các dòng xe ga sang trọng, thời trang, vận hành êm ái và thích hợp đi trong đô thị.'),
(2, 'Xe số', 'Dòng xe số phổ thông, bền bỉ, tiết kiệm nhiên liệu tối đa và dễ dàng di chuyển trên mọi địa hình.'),
(3, 'Xe côn tay', 'Dành cho các bạn trẻ đam mê trải nghiệm, chủ động kiểm soát tay côn và tốc độ.'),
(4, 'Xe phân khối lớn', 'Dòng xe tay côn từ 175cc trở lên dành cho các tín đồ tốc độ và đi tour đường dài.');

-- 2. Dữ liệu bảng Xe máy (Motorbikes)
INSERT INTO motorbikes (id, category_id, name, license_plate, brand, price_per_day, status, image) VALUES
(1, 1, 'Honda Vision 2023', '29-G1 123.45', 'Honda', 150000.00, 'available', ''),
(2, 1, 'Honda Air Blade 125', '29-G1 678.90', 'Honda', 180000.00, 'available', ''),
(3, 3, 'Yamaha Exciter 150', '29-H1 999.99', 'Yamaha', 200000.00, 'rented', ''),
(4, 2, 'Honda Wave Alpha', '29-K1 444.44', 'Honda', 100000.00, 'available', ''),
(5, 3, 'Honda Winner X V3', '29-F1 555.55', 'Honda', 200000.00, 'maintenance', ''),
(6, 1, 'Vespa Sprint 125', '29-E1 888.88', 'Piaggio', 250000.00, 'available', '');

-- 3. Dữ liệu bảng Khách hàng (Customers)
INSERT INTO customers (id, full_name, phone, email, identity_card, address) VALUES
(1, 'Nguyễn Văn A', '0987654321', 'anguyen@gmail.com', '001095001234', '123 Đường Láng, Đống Đa, Hà Nội'),
(2, 'Trần Thị B', '0912345678', 'btran@gmail.com', '048098005678', '456 Lê Lợi, Hải Châu, Đà Nẵng'),
(3, 'Lê Văn C', '0909090909', 'cle@gmail.com', '079099009999', '789 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh');

-- 4. Dữ liệu bảng Hợp đồng thuê xe (Rentals)
INSERT INTO rentals (id, customer_id, motorbike_id, start_date, end_date, total_price, status) VALUES
(1, 1, 3, '2026-05-20', '2026-05-23', 600000.00, 'active'),
(2, 2, 4, '2026-05-15', '2026-05-17', 200000.00, 'completed');

-- 5. Dữ liệu bảng Người dùng (Users)
-- Mật khẩu mặc định của admin là 'admin'
-- Mật khẩu mặc định của nhanvien là 'nhanvien'
INSERT INTO users (id, username, password, full_name, role) VALUES
(1, 'admin', '$2y$10$S2Nyo070y9J.PcSv8JxN1u3eh0NsXzjgynrr2xMdoPUrQQxy.F3jG', 'Nguyễn Văn Admin', 'admin'),
(2, 'nhanvien', '$2y$10$aNK9wEmGxboyoxqHEwEY5.OmmAYU1SILmdouu818At/XvQyVq.ve.', 'Trần Thị Nhân Viên', 'staff');
