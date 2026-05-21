<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

try {
    // 1. Tổng số xe
    $stmt_total = $pdo->query("SELECT COUNT(*) FROM motorbikes");
    $total_bikes = $stmt_total->fetchColumn();

    // 2. Số xe đang cho thuê
    $stmt_rented = $pdo->query("SELECT COUNT(*) FROM motorbikes WHERE status = 'rented'");
    $rented_bikes = $stmt_rented->fetchColumn();

    // 3. Tổng doanh thu dự kiến
    $stmt_revenue = $pdo->query("SELECT SUM(total_price) FROM rentals");
    $total_revenue = $stmt_revenue->fetchColumn() ?? 0;

    // 4. Tổng số khách hàng
    $stmt_customers = $pdo->query("SELECT COUNT(*) FROM customers");
    $total_customers = $stmt_customers->fetchColumn();

} catch (PDOException $e) {
    die("Lỗi: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MotorRental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php require_once 'navbar.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">Bảng điều khiển (Dashboard)</h2>

    <div class="row g-4">
        <!-- Tổng số xe -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary text-white rounded-circle p-3 me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        🏍️
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Tổng số xe</h6>
                        <h3 class="fw-bold mb-0"><?= $total_bikes ?></h3>
                    </div>
                </div>
                <a href="modules/motorbike/index.php" class="stretched-link"></a>
            </div>
        </div>

        <!-- Đang cho thuê -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-danger text-white rounded-circle p-3 me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        🔑
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Đang cho thuê</h6>
                        <h3 class="fw-bold mb-0"><?= $rented_bikes ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Khách hàng -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-info text-white rounded-circle p-3 me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        👥
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Khách hàng</h6>
                        <h3 class="fw-bold mb-0"><?= $total_customers ?></h3>
                    </div>
                </div>
                <a href="modules/customer/index.php" class="stretched-link"></a>
            </div>
        </div>

        <!-- Doanh thu dự kiến -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success text-white rounded-circle p-3 me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        💵
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Doanh thu</h6>
                        <h3 class="fw-bold mb-0 text-success"><?= number_format($total_revenue, 0, ',', '.') ?>đ</h3>
                    </div>
                </div>
                <a href="modules/rental/index.php" class="stretched-link"></a>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card shadow-sm p-4 text-center">
                <h4 class="mb-4">Phím tắt quản lý nhanh</h4>
                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <a href="modules/category/index.php" class="btn btn-outline-primary p-3" style="width: 150px;">
                        <span class="d-block h4 mb-0">📋</span>
                        Loại xe
                    </a>
                    <a href="modules/motorbike/index.php" class="btn btn-outline-primary p-3" style="width: 150px;">
                        <span class="d-block h4 mb-0">🏍️</span>
                        Xe máy
                    </a>
                    <a href="modules/customer/index.php" class="btn btn-outline-primary p-3" style="width: 150px;">
                        <span class="d-block h4 mb-0">👥</span>
                        Khách hàng
                    </a>
                    <a href="modules/rental/index.php" class="btn btn-outline-primary p-3" style="width: 150px;">
                        <span class="d-block h4 mb-0">📝</span>
                        Hợp đồng
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
