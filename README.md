# HƯỚNG DẪN DI CHUYỂN DỰ ÁN VÀ THIẾT LẬP TRÊN MÁY BÁO CÁO (XAMPP + MYSQL)

Tài liệu này hướng dẫn bạn cách đẩy mã nguồn lên GitHub, tải về máy tính khác (máy báo cáo hoặc máy của nhà trường), thiết lập cơ sở dữ liệu và chạy demo trước mặt giảng viên mà không gặp bất kỳ lỗi nào.

---

## 📌 PHẦN 1: Đẩy mã nguồn lên GitHub (Từ máy hiện tại)

Nếu bạn chưa tạo repo trên GitHub, hãy làm theo các bước sau:

1. **Truy cập GitHub**: Tạo một repository mới (ví dụ đặt tên là `motorbike-rental`).
2. **Khởi tạo Git trong thư mục dự án**:
   Mở terminal (PowerShell hoặc CMD) tại thư mục `motorbike-rental` và chạy các lệnh:
   ```bash
   git init
   git add .
   git commit -m "Initial commit - Cập nhật database và dynamic routing"
   git branch -M main
   git remote add origin <URL_REPO_GITHUB_CỦA_BẠN>
   git push -u origin main
   ```

*Lưu ý:* Thư mục ảnh `assets/uploads/` đã được đặt tệp `.gitkeep` nên sẽ được lưu giữ cấu trúc thư mục trên GitHub đầy đủ. Khi tải về máy mới, chức năng tải ảnh lên vẫn hoạt động hoàn hảo.

---

## 📌 PHẦN 2: Thiết lập trên máy mới (Máy báo cáo / Máy nhà trường)

### Bước 1: Sao chép dự án vào XAMPP
1. Clone hoặc tải ZIP dự án từ GitHub về máy mới.
2. Giải nén/Đặt thư mục dự án vào thư mục **`htdocs`** của XAMPP trên máy mới.
   *Ví dụ đường dẫn:* `C:\xampp\htdocs\motorbike-rental`
   
> [!IMPORTANT]
> **Không lo lỗi 404 hoặc đường dẫn tĩnh**: Nhờ cơ chế **Dynamic Root Path (BASE_URL động)** đã được lập trình sẵn trong hệ thống, bạn có thể đặt tên thư mục dự án là bất kỳ tên nào (ví dụ: `motorbike-rental`, `baitaplon`, `web-thue-xe`,...) thì hệ thống vẫn tự động nhận diện chính xác và hoạt động mượt mà!

---

### Bước 2: Tự động khởi tạo Cơ sở dữ liệu (Không cần làm gì cả!)
Dự án đã được tích hợp tính năng **Tự động cấu hình và tạo Database (Auto-Database Setup & Seeding)**:
* Bạn **không cần** truy cập phpMyAdmin tạo database bằng tay.
* Bạn **không cần** import file `database.sql` thủ công.
* Khi bạn bật Apache và MySQL trong XAMPP, sau đó truy cập vào trang web trên trình duyệt (`http://localhost/<tên_thư_mục_dự_án>/`), hệ thống sẽ:
  1. Tự động kiểm tra và tạo cơ sở dữ liệu `motor_rental_db` nếu chưa tồn tại.
  2. Tự động đọc và chạy file `database.sql` để tạo tất cả các bảng và điền sẵn dữ liệu kiểm thử tiếng Việt đầy đủ.
  3. Quá trình này diễn ra hoàn toàn tự động và trong chưa đầy 1 giây, sau đó chuyển hướng bạn thẳng đến màn hình Đăng nhập!

---

### Bước 3: Cấu hình kết nối Database (Chỉ thực hiện nếu máy mới đổi mật khẩu MySQL)
Mặc định XAMPP cài đặt không có mật khẩu root, do đó hệ thống tự động kết nối và khởi tạo. Chỉ trong trường hợp MySQL của máy mới có đặt mật khẩu hoặc đổi cổng, bạn mới cần:
1. Mở file [config/db.php](config/db.php) trong thư mục dự án.
2. Thay đổi cấu hình kết nối cho khớp với máy mới:
   ```php
   $host = 'localhost';
   $dbname = 'motor_rental_db';
   $username = 'root'; // Tên đăng nhập MySQL trên máy mới
   $password = 'mật_khẩu_mysql'; // Điền mật khẩu MySQL nếu có
   ```

---

## 📌 PHẦN 3: Đăng nhập & Báo cáo với Giảng viên

1. Mở trình duyệt và truy cập: `http://localhost/<tên_thư_mục_dự_án>/`
2. Hệ thống sẽ tự động chuyển hướng bạn đến trang đăng nhập (`/admin/login.php`).
3. Sử dụng các tài khoản kiểm thử Tiếng Việt đã được thiết lập sẵn trong Database để đăng nhập:

| Tài khoản (Username) | Mật khẩu (Password) | Vai trò (Role) | Tên hiển thị (Full Name) |
| :--- | :--- | :--- | :--- |
| **`admin`** | **`admin`** | Quản trị viên | Nguyễn Văn Admin |
| **`nhanvien`** | **`nhanvien`** | Nhân viên | Trần Thị Nhân Viên |

### ✨ Các tính năng sẵn sàng để show giảng viên:
- **Trang chủ Dashboard**: Hiển thị tổng số xe máy, số xe đang thuê, tổng doanh thu thực tế được tự động tính toán dựa trên dữ liệu thuê xe mẫu.
- **Quản lý Xe máy**: Đầy đủ dữ liệu xe mẫu (Vision, Exciter, Vespa,...) hiển thị trạng thái Trống/Đang thuê/Bảo trì rất sinh động. Có chức năng thêm mới xe máy kèm upload ảnh.
- **Quản lý Khách hàng**: Hiển thị danh sách khách hàng mẫu bằng tiếng Việt chuẩn mã hóa UTF-8 (Nguyễn Văn A, Trần Thị B,...).
- **Lập phiếu thuê xe**: Tính toán tự động tổng tiền theo số ngày thuê bằng Javascript thời gian thực cực kỳ mượt mà.
