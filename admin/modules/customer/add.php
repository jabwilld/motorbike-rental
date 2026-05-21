<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

$error = '';
$full_name = '';
$phone = '';
$email = '';
$identity_card = '';
$address = '';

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
            // Check unique phone
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE phone = :phone");
            $stmt->execute(['phone' => $phone]);
            if ($stmt->fetchColumn() > 0) {
                $error = 'Số điện thoại này đã được đăng ký bởi khách hàng khác!';
            } else {
                // Check unique CCCD/Identity Card
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE identity_card = :id_card");
                $stmt->execute(['id_card' => $identity_card]);
                if ($stmt->fetchColumn() > 0) {
                    $error = 'Số CCCD/CMND này đã tồn tại trên hệ thống!';
                } else {
                    // Insert customer
                    $sql = "INSERT INTO customers (full_name, phone, email, identity_card, address) 
                            VALUES (:name, :phone, :email, :card, :addr)";
                    $ins_stmt = $pdo->prepare($sql);
                    $ins_stmt->execute([
                        'name' => $full_name,
                        'phone' => $phone,
                        'email' => $email ?: null,
                        'card' => $identity_card,
                        'addr' => $address ?: null
                    ]);

                    $_SESSION['success'] = 'Thêm khách hàng mới thành công!';
                    header('Location: index.php');
                    exit;
                }
            }
        } catch (PDOException $e) {
            $error = 'Lỗi CSDL: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Khách hàng mới - MotorRental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php require_once '../../navbar.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Thêm Khách hàng mới</h5>
                    <a href="index.php" class="btn btn-sm btn-light">Quay lại danh sách</a>
                </div>
                <div class="card-body p-4 bg-white">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="add.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="full_name" class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="full_name" name="full_name" value="<?= htmlspecialchars($full_name) ?>" required placeholder="VD: Nguyễn Văn A">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>" required placeholder="VD: 0987654321">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="identity_card" class="form-label fw-bold">Số CCCD / CMND <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="identity_card" name="identity_card" value="<?= htmlspecialchars($identity_card) ?>" required placeholder="Nhập số CCCD 12 số">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">Địa chỉ Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="VD: email@example.com">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label fw-bold">Địa chỉ thường trú</label>
                            <textarea class="form-control" id="address" name="address" rows="3" placeholder="Nhập địa chỉ của khách hàng..."><?= htmlspecialchars($address) ?></textarea>
                        </div>

                        <hr>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Lưu khách hàng</button>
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
