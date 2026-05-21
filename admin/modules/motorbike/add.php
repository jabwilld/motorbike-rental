<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

$error = '';
$categories = [];

// Fetch categories for dropdown
try {
    $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Lỗi: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $license_plate = trim($_POST['license_plate'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $brand = trim($_POST['brand'] ?? '');
    $price_per_day = $_POST['price_per_day'] ?? 0;
    $status = $_POST['status'] ?? 'available';
    $image_name = '';

    // Simple validation
    if (empty($name) || empty($license_plate) || empty($category_id) || empty($price_per_day)) {
        $error = 'Vui lòng nhập đầy đủ các trường bắt buộc (*)!';
    } else {
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../../assets/uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($file_ext, $allowed_exts)) {
                $image_name = time() . '_' . uniqid() . '.' . $file_ext;
                $target_file = $upload_dir . $image_name;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    $error = 'Lỗi khi upload ảnh!';
                }
            } else {
                $error = 'Định dạng ảnh không hợp lệ (Chỉ chấp nhận JPG, PNG, WEBP).';
            }
        }

        if (empty($error)) {
            try {
                $sql = "INSERT INTO motorbikes (category_id, name, license_plate, brand, price_per_day, status, image) 
                        VALUES (:cat_id, :name, :plate, :brand, :price, :status, :img)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'cat_id' => $category_id,
                    'name' => $name,
                    'plate' => $license_plate,
                    'brand' => $brand,
                    'price' => $price_per_day,
                    'status' => $status,
                    'img' => $image_name
                ]);

                $_SESSION['success'] = 'Thêm xe máy mới thành công!';
                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $error = 'Biển số xe này đã tồn tại trên hệ thống!';
                } else {
                    $error = 'Lỗi CSDL: ' . $e->getMessage();
                }
                // If DB fails, delete uploaded image if any
                if ($image_name && file_exists($upload_dir . $image_name)) {
                    unlink($upload_dir . $image_name);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Xe máy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require_once '../../navbar.php'; ?>
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Thêm Xe máy mới</h5>
                    <a href="index.php" class="btn btn-sm btn-light">Quay lại</a>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="add.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tên xe <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required placeholder="VD: Honda Vision 2023">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Biển số <span class="text-danger">*</span></label>
                                <input type="text" name="license_plate" class="form-control" required placeholder="VD: 29-G1 123.45">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Loại xe <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">-- Chọn loại xe --</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Hãng xe</label>
                                <input type="text" name="brand" class="form-control" placeholder="VD: Honda, Yamaha...">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Giá thuê/Ngày (VNĐ) <span class="text-danger">*</span></label>
                                <input type="number" name="price_per_day" class="form-control" required min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Trạng thái</label>
                                <select name="status" class="form-select">
                                    <option value="available">Trống</option>
                                    <option value="rented">Đang thuê</option>
                                    <option value="maintenance">Bảo trì</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Hình ảnh</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <div class="form-text">Định dạng hỗ trợ: JPG, PNG, WEBP.</div>
                            </div>
                        </div>
                        <hr>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Lưu thông tin xe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
