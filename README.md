# 3D Shop - Hệ thống bán hàng mô hình 3D

Hệ thống bán hàng mô hình 3D được xây dựng bằng PHP thuần với kiến trúc MVC.

## Tính năng

### Dành cho người dùng
- Xem trang chủ với sản phẩm nổi bật
- Xem toàn bộ sản phẩm (shop) với tìm kiếm và lọc theo danh mục
- Xem chi tiết sản phẩm với mô hình 3D tương tác (Model Viewer + AR trên điện thoại)
- Tự động tăng lượt xem sản phẩm
- Đăng ký và đăng nhập tài khoản
- Quản lý giỏ hàng (thêm, xóa, cập nhật số lượng) - lưu trong database
- Thanh toán đơn hàng (COD + ghi chú, địa chỉ)
- Xem lịch sử đơn hàng
- Giao diện responsive 100%

### Dành cho Admin
- Dashboard tổng quan với thống kê
- Quản lý sản phẩm (CRUD hoàn chỉnh)
  - Xem danh sách, tìm kiếm, phân trang
  - Thêm sản phẩm mới (upload file .glb/.gltf + thumbnail)
  - Sửa sản phẩm (có thể thay file mới)
  - Xóa sản phẩm (xóa cả file trên server)
- Quản lý đơn hàng
  - Xem tất cả đơn hàng với lọc theo trạng thái
  - Xem chi tiết đơn hàng
  - Cập nhật trạng thái đơn hàng
  - Phân trang
- Quản lý người dùng
  - Xem danh sách, tìm kiếm
  - Thay đổi vai trò (user ↔ admin)
  - Xóa người dùng

## Cài đặt

### Yêu cầu
- XAMPP (PHP 7.4+)
- MySQL/MariaDB
- Apache với mod_rewrite

### Các bước cài đặt

1. **Clone hoặc copy project vào thư mục htdocs của XAMPP**
   ```
   C:\xampp\htdocs\3Dshop
   ```

2. **Tạo database**
   - Mở phpMyAdmin (http://localhost/phpmyadmin)
   - Import file `database.sql` để tạo database và các bảng

3. **Cấu hình database**
   - Mở file `config/database.php`
   - Điều chỉnh thông tin kết nối nếu cần:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', '3dshop');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```

4. **Cấu hình BASE_URL**
   - Mở file `config/constants.php`
   - Điều chỉnh BASE_URL nếu project không ở root:
     ```php
     define('BASE_URL', 'http://localhost/3Dshop/');
     ```

5. **Tạo thư mục uploads**
   - Đảm bảo thư mục `public/uploads/` tồn tại và có quyền ghi

6. **Bật mod_rewrite trong Apache**
   - Mở `httpd.conf` trong XAMPP
   - Tìm và bỏ comment dòng: `LoadModule rewrite_module modules/mod_rewrite.so`

7. **Truy cập website**
   - Mở trình duyệt: `http://localhost/3Dshop/`

## Tài khoản mặc định

- **Admin:**
  - Username: `admin`
  - Password: `admin123`

## Cấu trúc project

```
3Dshop/
├── config/          # Cấu hình (database, constants)
├── core/            # Core classes (Router, Database, BaseController)
├── controllers/     # Controllers
├── models/          # Models
├── views/           # Views
│   ├── layouts/     # Layout chung
│   ├── admin/       # Views admin
│   ├── auth/        # Views đăng nhập/đăng ký
│   ├── cart/        # Views giỏ hàng
│   ├── home/        # Views trang chủ
│   ├── order/       # Views đơn hàng
│   └── product/     # Views sản phẩm
├── public/          # Public files
│   └── uploads/     # Thư mục upload file
├── view/            # Assets cũ (CSS, JS, images)
├── index.php        # Entry point duy nhất
├── .htaccess        # URL rewriting
└── database.sql     # Database schema
```

## Bảo mật

- Password được hash bằng `password_hash()`
- Sử dụng prepared statements chống SQL injection
- Session quản lý đăng nhập
- Upload file an toàn (chỉ cho phép .glb, .gltf, .jpg, .png)
- Kiểm tra quyền truy cập (requireLogin, requireAdmin)

## Model Viewer 3D

Website sử dụng Google Model Viewer để hiển thị mô hình 3D:
- Hỗ trợ file .glb và .gltf
- Tương tác 3D (xoay, zoom, pan)
- AR trên điện thoại (WebXR, Scene Viewer, Quick Look)

## Ghi chú

- Đảm bảo thư mục `public/uploads/` có quyền ghi
- File upload được lưu với tên unique để tránh trùng lặp
- Khi xóa sản phẩm, file trên server cũng sẽ bị xóa

## License

MIT License







