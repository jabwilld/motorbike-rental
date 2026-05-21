<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

try {
    // Check if the customer exists
    $stmt = $pdo->prepare("SELECT id FROM customers WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $customer = $stmt->fetch();

    if ($customer) {
        // Check if there are active rental contracts associated with this customer
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM rentals WHERE customer_id = :cust_id");
        $stmt_check->execute(['cust_id' => $id]);
        $has_rentals = $stmt_check->fetchColumn() > 0;

        if ($has_rentals) {
            $_SESSION['error'] = 'Không thể xóa khách hàng này vì đang tồn tại hợp đồng thuê xe liên quan!';
        } else {
            // Delete the customer
            $del_stmt = $pdo->prepare("DELETE FROM customers WHERE id = :id");
            if ($del_stmt->execute(['id' => $id])) {
                $_SESSION['success'] = 'Xóa thông tin khách hàng thành công!';
            } else {
                $_SESSION['error'] = 'Lỗi CSDL khi xóa khách hàng!';
            }
        }
    } else {
        $_SESSION['error'] = 'Khách hàng không tồn tại!';
    }
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $_SESSION['error'] = 'Không thể xóa khách hàng vì đang có các dữ liệu liên quan!';
    } else {
        $_SESSION['error'] = 'Lỗi hệ thống: ' . $e->getMessage();
    }
}

header('Location: index.php');
exit;
?>
