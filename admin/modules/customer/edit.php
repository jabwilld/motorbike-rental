<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

$error = '';
$id = $_GET['id'] ?? null;

if (!$id) {
    $_SESSION['error'] = 'Không tìm thấy ID khách hàng!';
    header('Location: index.php');
    exit;
}

// Fetch current customer details
try {
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $customer = $stmt->fetch();

    if (!$customer) {
        $_SESSION['error'] = 'Khách hàng không tồn tại!';
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    die("Lỗi CSDL: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $identity_card = trim($_POST['identity_card'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // Validate inputs
    if (empty($full_name) || empty($phone) || empty($identity_card)) {
        $error = 'Vui lòng nhập đầy đủ các trường bắt buộc (*)!';
    } else {
        try {
            // Check unique phone (excluding current customer)
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE phone = :phone AND id != :id");
            $stmt->execute(['phone' => $phone, 'id' => $id]);
            if ($stmt->fetchColumn() > 0) {
                $error = 'Số điện thoại này đã được đăng ký bởi khách hàng khác!';
            } else {
                // Check unique CCCD/Identity Card (excluding current customer)
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE identity_card = :id_card AND id != :id");
                $stmt->execute(['id_card' => $identity_card, 'id' => $id]);
                if ($stmt->fetchColumn() > 0) {
                    $error = 'Số CCCD/CMND này đã tồn tại trên hệ thống!';
                } else {
                    // Update customer record
                    $sql = "UPDATE customers SET 
                            full_name = :name, 
                            phone = :phone, 
                            email = :email, 
                            identity_card = :card, 
                            address = :addr 
                            WHERE id = :id";
                    $up_stmt = $pdo->prepare($sql);
                    $up_stmt->execute([
                        'name' => $full_name,
                        'phone' => $phone,
                        'email' => $email ?: null,
                        'card' => $identity_card,
                        'addr' => $address ?: null,
                        'id' => $id
                    ]);

                    $_SESSION['success'] = 'Cập nhật thông tin khách hàng thành công!';
                    header('Location: index.php');
                    exit;
                }
            }
        } catch (PDOException $e) {
            $error = 'Lỗi cập nhật CSDL: ' . $e->getMessage();
        }
    }
} else {
    // Populate form with current values on GET request
    $full_name = $customer['full_name'];
    $phone = $customer['phone'];
    $email = $customer['email'];
    $identity_card = $customer['identity_card'];
    $address = $customer['address'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa Khách hàng - MotorRental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php require_once '../../navbar.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Chỉnh sửa Khách hàng (#<?= htmlspecialchars($id) ?>)</h5>
                    <a href="index.php" class="btn btn-sm btn-outline-dark">Quay lại danh sách</a>
                </div>
                <div class="card-body p-4 bg-white">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="edit.php?id=<?= htmlspecialchars($id) ?>" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="full_name" class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="full_name" name="full_name" value="<?= htmlspecialchars($full_name) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="identity_card" class="form-label fw-bold">Số CCCD / CMND <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="identity_card" name="identity_card" value="<?= htmlspecialchars($identity_card) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">Địa chỉ Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email ?: '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label fw-bold">Địa chỉ thường trú</label>
                            <textarea class="form-control" id="address" name="address" rows="3"><?= htmlspecialchars($address ?: '') ?></textarea>
                        </div>

                        <hr>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg fw-bold">Cập nhật thông tin</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
