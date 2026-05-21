<?php
require_once '../../../includes/auth.php';
require_once '../../../config/db.php';

$error = '';
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

// Fetch current data
try {
    $stmt = $pdo->prepare("SELECT * FROM motorbikes WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $bike = $stmt->fetch();

    if (!$bike) {
        $_SESSION['error'] = 'Không tìm thấy xe!';
        header('Location: index.php');
        exit;
    }

    $stmt_cat = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
    $categories = $stmt_cat->fetchAll();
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
    $image_name = $bike['image']; // Keep old image by default

    if (empty($name) || empty($license_plate) || empty($category_id) || empty($price_per_day)) {
        $error = 'Vui lòng nhập đầy đủ các trường bắt buộc!';
    } else {
        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../../assets/uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($file_ext, $allowed_exts)) {
                $new_image_name = time() . '_' . uniqid() . '.' . $file_ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_image_name)) {
                    // Delete old image if exists
                    if ($bike['image'] && file_exists($upload_dir . $bike['image'])) {
                        unlink($upload_dir . $bike['image']);
                    }
                    $image_name = $new_image_name;
                } else {
                    $error = 'Lỗi khi upload ảnh mới!';
                }
            } else {
                $error = 'Định dạng ảnh không hợp lệ.';
            }
        }

        if (empty($error)) {
            try {
                $sql = "UPDATE motorbikes SET 
                        category_id = :cat_id, 
                        name = :name, 
                        license_plate = :plate, 
                        brand = :brand, 
                        price_per_day = :price, 
                        status = :status, 
                        image = :img 
                        WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'cat_id' => $category_id,
                    'name' => $name,
                    'plate' => $license_plate,
                    'brand' => $brand,
                    'price' => $price_per_day,
                    'status' => $status,
                    'img' => $image_name,
                    'id' => $id
                ]);

                $_SESSION['success'] = 'Cập nhật thông tin xe thành công!';
                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                $error = 'Lỗi CSDL: ' . $e->getMessage();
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
    <title>Sửa Xe máy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require_once '../../navbar.php'; ?>
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Chỉnh sửa thông tin xe máy</h5>
                    <a href="index.php" class="btn btn-sm btn-outline-dark">Quay lại</a>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="edit.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tên xe <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($bike['name']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Biển số <span class="text-danger">*</span></label>
                                <input type="text" name="license_plate" class="form-control" value="<?= htmlspecialchars($bike['license_plate']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Loại xe <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $bike['category_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Hãng xe</label>
                                <input type="text" name="brand" class="form-control" value="<?= htmlspecialchars($bike['brand']) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Giá thuê/Ngày (VNĐ) <span class="text-danger">*</span></label>
                                <input type="number" name="price_per_day" class="form-control" value="<?= $bike['price_per_day'] ?>" required min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Trạng thái</label>
                                <select name="status" class="form-select">
                                    <option value="available" <?= $bike['status'] == 'available' ? 'selected' : '' ?>>Trống</option>
                                    <option value="rented" <?= $bike['status'] == 'rented' ? 'selected' : '' ?>>Đang thuê</option>
                                    <option value="maintenance" <?= $bike['status'] == 'maintenance' ? 'selected' : '' ?>>Bảo trì</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Hình ảnh hiện tại</label><br>
                                <?php if ($bike['image']): ?>
                                    <img src="../../../assets/uploads/<?= htmlspecialchars($bike['image']) ?>" class="img-thumbnail mb-2" style="max-width: 200px;">
                                <?php else: ?>
                                    <p class="text-muted">Chưa có ảnh.</p>
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <small class="text-muted">Chọn ảnh mới nếu muốn thay đổi.</small>
                            </div>
                        </div>
                        <hr>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-lg">Cập nhật thông tin</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
