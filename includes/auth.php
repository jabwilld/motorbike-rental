<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra nếu chưa tồn tại session admin_id
if (!isset($_SESSION['admin_id'])) {
    // Tự động tìm đường dẫn thư mục gốc của dự án (Dynamic BASE_URL) để chuyển hướng chính xác
    $script_name = $_SERVER['SCRIPT_NAME'] ?? '';
    $admin_pos = strpos($script_name, '/admin/');
    $base_path = ($admin_pos !== false) ? substr($script_name, 0, $admin_pos) : '';

    header("Location: " . $base_path . "/admin/login.php");
    exit;
}
?>
