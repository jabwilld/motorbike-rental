<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_script = $_SERVER['SCRIPT_NAME'] ?? '';

// Tự động tìm đường dẫn thư mục gốc của dự án (Dynamic BASE_URL) để liên kết chính xác
$admin_pos = strpos($current_script, '/admin/');
$base_path = ($admin_pos !== false) ? substr($current_script, 0, $admin_pos) : '';

// Xác định tab active
$is_dashboard = (strpos($current_script, '/admin/index.php') !== false);
$is_category = (strpos($current_script, '/admin/modules/category/') !== false);
$is_motorbike = (strpos($current_script, '/admin/modules/motorbike/') !== false);
$is_customer = (strpos($current_script, '/admin/modules/customer/') !== false);
$is_rental = (strpos($current_script, '/admin/modules/rental/') !== false);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= $base_path ?>/admin/index.php">
            <span class="me-2">🏍️</span> MOTORRENTAL INTERNAL
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $is_dashboard ? 'active fw-bold text-primary' : '' ?>" href="<?= $base_path ?>/admin/index.php">
                        📊 Bảng điều khiển
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $is_category ? 'active fw-bold text-primary' : '' ?>" href="<?= $base_path ?>/admin/modules/category/index.php">
                        📋 Loại xe
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $is_motorbike ? 'active fw-bold text-primary' : '' ?>" href="<?= $base_path ?>/admin/modules/motorbike/index.php">
                        🏍️ Xe máy
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $is_customer ? 'active fw-bold text-primary' : '' ?>" href="<?= $base_path ?>/admin/modules/customer/index.php">
                        👥 Khách hàng
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $is_rental ? 'active fw-bold text-primary' : '' ?>" href="<?= $base_path ?>/admin/modules/rental/index.php">
                        📝 Hợp đồng
                    </a>
                </li>
            </ul>
            
            <div class="d-flex align-items-center gap-3 text-white">
                <div class="small">
                    <span class="text-muted">Nhân viên:</span> <strong class="text-light"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Staff') ?></strong>
                </div>
                <a href="<?= $base_path ?>/admin/logout.php" class="btn btn-outline-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?');">
                    Đăng xuất
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
    /* Styling refinements for active states and aesthetics */
    .navbar {
        border-bottom: 2px solid #343a40;
    }
    .nav-link {
        transition: color 0.2s, font-weight 0.2s;
    }
    .nav-link:hover {
        color: #0d6efd !important;
    }
    .nav-link.active {
        border-bottom: 2px solid #0d6efd;
    }
</style>
