<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

$error = '';
$name = '';
$description = '';

// Xử lý khi form được submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate dữ liệu
    if (empty($name)) {
        $error = 'Vui lòng nhập tên loại xe!';
    } else {
        try {
            // Thêm vào database
            $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (:name, :description)");
            $stmt->execute(['name' => $name, 'description' => $description]);
            
            $_SESSION['success'] = 'Thêm loại xe thành công!';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Lỗi hệ thống: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Loại xe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require_once '../../navbar.php'; ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Thêm Loại xe mới</h5>
                    <a href="index.php" class="btn btn-sm btn-light">Quay lại danh sách</a>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="add.php" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Tên loại xe <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Ví dụ: Xe tay ga, Xe số..." required>
                            <div class="form-text">Tên loại xe không được để trống.</div>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Mô tả chi tiết</label>
                            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Nhập mô tả thêm về loại xe..."><?= htmlspecialchars($description) ?></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Lưu loại xe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
