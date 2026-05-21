<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

$error = '';
$id = $_GET['id'] ?? null;

// Kiểm tra ID hợp lệ
if (!$id) {
    $_SESSION['error'] = 'Không tìm thấy thông tin loại xe!';
    header('Location: index.php');
    exit;
}

// Lấy thông tin loại xe hiện tại
try {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $category = $stmt->fetch();

    if (!$category) {
        $_SESSION['error'] = 'Loại xe không tồn tại!';
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    die("Lỗi truy vấn: " . $e->getMessage());
}

// Xử lý khi form được submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate dữ liệu
    if (empty($name)) {
        $error = 'Vui lòng nhập tên loại xe!';
    } else {
        try {
            // Cập nhật database
            $stmt = $pdo->prepare("UPDATE categories SET name = :name, description = :description WHERE id = :id");
            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'id' => $id
            ]);
            
            $_SESSION['success'] = 'Cập nhật loại xe thành công!';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Lỗi hệ thống: ' . $e->getMessage();
        }
    }
} else {
    // Đổ dữ liệu mặc định vào form khi mới truy cập (GET)
    $name = $category['name'];
    $description = $category['description'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Loại xe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require_once '../../navbar.php'; ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Cập nhật Loại xe (#<?= htmlspecialchars($id) ?>)</h5>
                    <a href="index.php" class="btn btn-sm btn-light">Quay lại danh sách</a>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="edit.php?id=<?= htmlspecialchars($id) ?>" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Tên loại xe <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Mô tả chi tiết</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">Lưu thay đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
