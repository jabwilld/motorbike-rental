<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    $_SESSION['error'] = 'Không tìm thấy ID loại xe để xóa!';
    header('Location: index.php');
    exit;
}

try {
    // Thực hiện xóa loại xe
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
    $stmt->execute(['id' => $id]);
    
    $_SESSION['success'] = 'Xóa loại xe thành công!';
} catch (PDOException $e) {
    // Bắt lỗi khi vi phạm khóa ngoại (vd: bảng motorbikes đang có xe thuộc loại này)
    if ($e->getCode() == 23000) {
        $_SESSION['error'] = 'Không thể xóa loại xe này vì đang có dữ liệu xe máy liên quan!';
    } else {
        $_SESSION['error'] = 'Lỗi xóa dữ liệu: ' . $e->getMessage();
    }
}

// Chuyển hướng về trang danh sách
header('Location: index.php');
exit;
?>
