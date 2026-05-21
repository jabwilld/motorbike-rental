<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

// Fetch customers from database
try {
    $stmt = $pdo->query("SELECT * FROM customers ORDER BY id DESC");
    $customers = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Lỗi truy vấn CSDL: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Khách hàng - MotorRental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php require_once '../../navbar.php'; ?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Danh sách Khách hàng</h2>
        <a href="add.php" class="btn btn-primary">➕ Thêm khách hàng mới</a>
    </div>

    <!-- Hiển thị thông báo thành công / thất bại -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th width="5%">ID</th>
                    <th width="20%">Họ và tên</th>
                    <th width="15%">Số điện thoại</th>
                    <th width="20%">Email</th>
                    <th width="15%">Số CCCD</th>
                    <th width="15%">Địa chỉ</th>
                    <th width="10%">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($customers) > 0): ?>
                    <?php foreach ($customers as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['id']) ?></td>
                            <td><strong><?= htmlspecialchars($c['full_name']) ?></strong></td>
                            <td><?= htmlspecialchars($c['phone']) ?></td>
                            <td><?= htmlspecialchars($c['email'] ?: 'Chưa cập nhật') ?></td>
                            <td><code class="text-dark fw-bold"><?= htmlspecialchars($c['identity_card']) ?></code></td>
                            <td><?= htmlspecialchars($c['address'] ?: 'Chưa cập nhật') ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                                    <a href="delete.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng này?');">Xóa</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Chưa có khách hàng nào trong hệ thống. Hãy thêm mới!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
