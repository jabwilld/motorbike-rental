<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

$error = '';
$customers = [];
$motorbikes = [];

try {
    // 1. Lấy danh sách khách hàng
    $customers = $pdo->query("SELECT id, full_name, phone FROM customers ORDER BY full_name ASC")->fetchAll();
    
    // 2. Lấy danh sách xe đang 'Trống' (available)
    $motorbikes = $pdo->query("SELECT id, name, license_plate, price_per_day FROM motorbikes WHERE status = 'available' ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) {
    die("Lỗi tải dữ liệu: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'] ?? '';
    $motorbike_id = $_POST['motorbike_id'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $total_price = $_POST['total_price'] ?? 0;

    if (empty($customer_id) || empty($motorbike_id) || empty($start_date) || empty($end_date)) {
        $error = 'Vui lòng điền đầy đủ thông tin!';
    } else {
        try {
            // Bắt đầu TRANSACTION
            $pdo->beginTransaction();

            // 1. Thêm bản ghi vào bảng rentals
            $sql_rental = "INSERT INTO rentals (customer_id, motorbike_id, start_date, end_date, total_price, status) 
                           VALUES (:cus_id, :bike_id, :start, :end, :total, 'active')";
            $stmt_rental = $pdo->prepare($sql_rental);
            $stmt_rental->execute([
                'cus_id' => $customer_id,
                'bike_id' => $motorbike_id,
                'start' => $start_date,
                'end' => $end_date,
                'total' => $total_price
            ]);

            // 2. Cập nhật trạng thái xe thành 'rented'
            $sql_bike = "UPDATE motorbikes SET status = 'rented' WHERE id = :bike_id";
            $stmt_bike = $pdo->prepare($sql_bike);
            $stmt_bike->execute(['bike_id' => $motorbike_id]);

            // Commit nếu mọi thứ ok
            $pdo->commit();

            $_SESSION['success'] = 'Lập phiếu thuê xe thành công!';
            header('Location: index.php');
            exit;

        } catch (Exception $e) {
            // Rollback nếu có lỗi xảy ra
            $pdo->rollBack();
            $error = 'Lỗi xử lý: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lập phiếu thuê xe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require_once '../../navbar.php'; ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Lập Phiếu Thuê Xe Mới</h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="add.php" method="POST" id="rentalForm">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Chọn Khách hàng</label>
                            <select name="customer_id" class="form-select" required>
                                <option value="">-- Chọn khách hàng --</option>
                                <?php foreach ($customers as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['full_name']) ?> - <?= $c['phone'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Chọn Xe máy (Đang trống)</label>
                            <select name="motorbike_id" id="motorbike_id" class="form-select" required>
                                <option value="">-- Chọn xe --</option>
                                <?php foreach ($motorbikes as $m): ?>
                                    <option value="<?= $m['id'] ?>" data-price="<?= $m['price_per_day'] ?>">
                                        <?= htmlspecialchars($m['name']) ?> (<?= $m['license_plate'] ?>) - <?= number_format($m['price_per_day'], 0) ?>đ/ngày
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Ngày thuê</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" required value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Ngày trả (Dự kiến)</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" required>
                            </div>
                        </div>

                        <div class="card bg-warning bg-opacity-10 mb-3">
                            <div class="card-body py-2">
                                <h5 class="mb-0 text-center">TỔNG CỘNG: <span id="display_total" class="text-danger fw-bold">0</span> VNĐ</h5>
                                <input type="hidden" name="total_price" id="total_price_input" value="0">
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Xác nhận thuê xe</button>
                            <a href="index.php" class="btn btn-outline-secondary">Hủy bỏ</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const motorbikeSelect = document.getElementById('motorbike_id');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const displayTotal = document.getElementById('display_total');
    const totalPriceInput = document.getElementById('total_price_input');

    function calculateTotal() {
        const selectedOption = motorbikeSelect.options[motorbikeSelect.selectedIndex];
        const pricePerDay = selectedOption ? parseFloat(selectedOption.getAttribute('data-price')) : 0;
        
        const start = new Date(startDateInput.value);
        const end = new Date(endDateInput.value);

        if (pricePerDay > 0 && startDateInput.value && endDateInput.value) {
            const diffTime = end - start;
            let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            // Nếu trả cùng ngày, tính là 1 ngày
            if (diffDays <= 0) diffDays = 1;

            const total = diffDays * pricePerDay;
            displayTotal.innerText = total.toLocaleString('vi-VN');
            totalPriceInput.value = total;
        } else {
            displayTotal.innerText = '0';
            totalPriceInput.value = 0;
        }
    }

    motorbikeSelect.addEventListener('change', calculateTotal);
    startDateInput.addEventListener('change', calculateTotal);
    endDateInput.addEventListener('change', calculateTotal);
});
</script>
</body>
</html>
