<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

// Fetch motorbikes with category names
try {
    $sql = "SELECT m.*, c.name as category_name 
            FROM motorbikes m 
            JOIN categories c ON m.category_id = c.id 
            ORDER BY m.id DESC";
    $stmt = $pdo->query($sql);
    $motorbikes = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Lỗi truy vấn: " . $e->getMessage());
}

$status_labels = [
    'available' => '<span class="badge bg-success">Trống</span>',
    'rented' => '<span class="badge bg-danger">Đang thuê</span>',
    'maintenance' => '<span class="badge bg-warning text-dark">Bảo trì</span>'
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Xe máy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require_once '../../navbar.php'; ?>
<div class="container-fluid mt-5 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Danh sách Xe máy</h2>
        <a href="add.php" class="btn btn-primary">Thêm xe mới</a>
    </div>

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
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Hình ảnh</th>
                    <th>Tên xe</th>
                    <th>Biển số</th>
                    <th>Loại xe</th>
                    <th>Giá/Ngày</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($motorbikes) > 0): ?>
                    <?php foreach ($motorbikes as $bike): ?>
                        <tr>
                            <td><?= $bike['id'] ?></td>
                            <td>
                                <?php if ($bike['image']): ?>
                                    <img src="../../../assets/uploads/<?= htmlspecialchars($bike['image']) ?>" alt="<?= htmlspecialchars($bike['name']) ?>" style="width: 80px; height: 60px; object-fit: cover;" class="rounded border">
                                <?php else: ?>
                                    <span class="text-muted">No image</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($bike['name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($bike['brand']) ?></small></td>
                            <td><?= htmlspecialchars($bike['license_plate']) ?></td>
                            <td><?= htmlspecialchars($bike['category_name']) ?></td>
                            <td><?= number_format($bike['price_per_day'], 0, ',', '.') ?>đ</td>
                            <td><?= $status_labels[$bike['status']] ?? $bike['status'] ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="edit.php?id=<?= $bike['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                                    <a href="delete.php?id=<?= $bike['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xác nhận xóa xe này và ảnh liên quan?');">Xóa</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Chưa có xe nào trong danh sách.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
