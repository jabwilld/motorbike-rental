<?php
// config/db.php

$host = 'localhost';
$dbname = 'motor_rental_db';
$username = 'root'; // Thay đổi nếu cấu hình XAMPP của bạn khác
$password = ''; // Thay đổi nếu bạn có thiết lập mật khẩu cho MySQL

try {
    // 1. Kết nối MySQL không chỉ định dbname trước để tránh lỗi nếu DB chưa được tạo
    $dsn_init = "mysql:host=$host;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
    ];

    $pdo = new PDO($dsn_init, $username, $password, $options);
    
    // 2. Tự động tạo Database nếu chưa tồn tại
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // 3. Sử dụng Database
    $pdo->exec("USE `$dbname`");
    
    // 4. Kiểm tra xem bảng 'users' đã tồn tại chưa, nếu chưa thì import database.sql
    $tableExists = false;
    try {
        $result = $pdo->query("SELECT 1 FROM users LIMIT 1");
        $tableExists = true;
    } catch (Exception $e) {
        $tableExists = false;
    }
    
    if (!$tableExists) {
        $sql_file = __DIR__ . '/../database.sql';
        if (file_exists($sql_file)) {
            $sql = file_get_contents($sql_file);
            $pdo->exec($sql);
        }
    }

} catch (PDOException $e) {
    // Bắt lỗi kết nối và hiển thị
    die("Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage());
}
?>
