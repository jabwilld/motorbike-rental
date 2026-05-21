<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

try {
    // Fetch rentals with customer and motorbike info
    $sql = "SELECT r.*, c.full_name as customer_name, m.name as motorbike_name, m.license_plate 
            FROM rentals r
            JOIN customers c ON r.customer_id = c.id
            JOIN motorbikes m ON r.motorbike_id = m.id
            ORDER BY r.created_at DESC";
    $stmt = $pdo->query($sql);
    $rentals = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Lỗi: " . $e->getMessage());
}

$status_labels = [
    'pending' => '<span class="badge bg-secondary">Chờ duyệt</span>',
    'active' => '<span class="badge bg-primary">Đang thuê</span>',
    'completed' => '<span class="badge bg-success">Đã trả xe</span>',
    'cancelled' => '<span class="badge bg-danger">Đã hủy</span>'
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Hợp đồng thuê xe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require_once '../../navbar.php'; ?>
<div class="container-fluid mt-5 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Danh sách Hợp đồng thuê xe</h2>
        <a href="add.php" class="btn btn-primary">Lập phiếu thuê mới</a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã HĐ</th>
                    <th>Khách hàng</th>
                    <th>Xe máy</th>
                    <th>Ngày thuê</th>
                    <th>Ngày trả</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($rentals) > 0): ?>
                    <?php foreach ($rentals as $r): ?>
                        <tr>
                            <td>#<?= $r['id'] ?></td>
                            <td><?= htmlspecialchars($r['customer_name']) ?></td>
                            <td><?= htmlspecialchars($r['motorbike_name']) ?> (<?= htmlspecialchars($r['license_plate']) ?>)</td>
                            <td><?= date('d/m/Y', strtotime($r['start_date'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($r['end_date'])) ?></td>
                            <td class="fw-bold text-danger"><?= number_format($r['total_price'], 0, ',', '.') ?>đ</td>
                            <td><?= $status_labels[$r['status']] ?? $r['status'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center">Chưa có hợp đồng nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
