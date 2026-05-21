<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

try {
    // 1. Get the image filename before deleting record
    $stmt = $pdo->prepare("SELECT image FROM motorbikes WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $bike = $stmt->fetch();

    if ($bike) {
        $image_name = $bike['image'];
        $upload_dir = '../../../assets/uploads/';

        // 2. Delete the record from database
        $del_stmt = $pdo->prepare("DELETE FROM motorbikes WHERE id = :id");
        if ($del_stmt->execute(['id' => $id])) {
            
            // 3. Delete the image file from disk if it exists
            if ($image_name && file_exists($upload_dir . $image_name)) {
                unlink($upload_dir . $image_name);
            }
            
            $_SESSION['success'] = 'Xóa xe máy và ảnh liên quan thành công!';
        } else {
            $_SESSION['error'] = 'Lỗi khi xóa xe máy trong CSDL!';
        }
    } else {
        $_SESSION['error'] = 'Xe máy không tồn tại!';
    }
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $_SESSION['error'] = 'Không thể xóa xe này vì đang có hợp đồng thuê liên quan!';
    } else {
        $_SESSION['error'] = 'Lỗi hệ thống: ' . $e->getMessage();
    }
}

header('Location: index.php');
exit;
?>
