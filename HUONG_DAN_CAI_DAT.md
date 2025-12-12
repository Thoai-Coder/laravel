# HƯỚNG DẪN CÀI ĐẶT VÀ CHẠY DỰ ÁN

## Hệ Thống Quản Lý Khách Sạn

---

## 📋 YÊU CẦU HỆ THỐNG

Trước khi bắt đầu, đảm bảo máy tính của bạn đã cài đặt:

- **PHP** >= 8.2
- **Composer** (Trình quản lý thư viện PHP)
- **MySQL** >= 5.7 hoặc **MariaDB** >= 10.3
- **XAMPP**

---

## 🚀 HƯỚNG DẪN CÀI ĐẶT

### Bước 1: Tạo database mySQL trong xampp tên là quan_ly_khach_san


```

*Lưu ý: Quá trình này có thể mất vài phút để tải về tất cả các thư viện cần thiết.*


### Bước 2: Tạo Application Key

```bash
php artisan key:generate
```

### Bước 3: Chạy Migration

```bash
php artisan migrate
```

*Lệnh này sẽ tạo tất cả các bảng cần thiết trong database.*

### Bước 4: Seed Dữ Liệu Mẫu (Tùy chọn)

```bash
php artisan db:seed
```

*Lệnh này sẽ thêm dữ liệu mẫu vào database để test.*

### Bước 5: Chạy Ứng Dụng

```bash
php artisan serve
```

Ứng dụng sẽ chạy tại: **http://localhost:8000**

---

## 👥 TÀI KHOẢN MẶC ĐỊNH (Sau khi seed)

### Tài Khoản Admin
- **Email**: admin@example.com
- **Mật khẩu**: password
- **Vai trò**: Admin

### Tài Khoản Manager
- **Email**: manager@example.com
- **Mật khẩu**: password
- **Vai trò**: Manager

### Tài Khoản Khách Hàng
- **Email**: customer@example.com
- **Mật khẩu**: password
- **Vai trò**: Customer

---

## 📁 CẤU TRÚC THỨ MỤC

```
quan-ly-khach-san/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Các controller
│   │   ├── Middleware/        # Middleware
│   │   └── Requests/          # Form requests
│   ├── Models/                # Eloquent models
│   └── Services/              # Business logic services
├── database/
│   ├── migrations/            # Database migrations
│   ├── seeders/               # Database seeders
│   └── factories/             # Model factories
├── public/
│   ├── css/                   # CSS files
│   └── index.php              # Entry point
├── resources/
│   └── views/                 # Blade templates
│       ├── admin/             # Admin views
│       ├── auth/              # Authentication views
│       ├── customer/          # Customer views
│       └── layouts/           # Layout templates
├── routes/
│   └── web.php                # Web routes
├── storage/                   # Storage files
├── .env                       # Environment config
├── artisan                    # Artisan CLI
└── composer.json              # PHP dependencies
```

---
## 🌐 TRUY CẬP HỆ THỐNG

Sau khi cài đặt thành công:

1. **Trang chủ khách hàng**: http://localhost:8000/trang-chu
2. **Trang đăng nhập**: http://localhost:8000/dang-nhap
3. **Trang đăng ký**: http://localhost:8000/dang-ky
4. **Admin Dashboard**: http://localhost:8000/admin/dashboard (Sau khi đăng nhập với tài khoản admin)

---

## 📝 CÁC TÍNH NĂNG CHÍNH

### Dành cho Khách Hàng:
- ✅ Xem danh sách phòng và chi tiết
- ✅ Tìm kiếm, lọc phòng theo tiêu chí
- ✅ Đặt phòng online
- ✅ Xem lịch sử đặt phòng
- ✅ Hủy đặt phòng
- ✅ Quản lý thông tin cá nhân

### Dành cho Admin/Manager:
- ✅ Quản lý phòng (Thêm, sửa, xóa)
- ✅ Quản lý đặt phòng
- ✅ Quản lý người dùng
- ✅ Xác nhận/Hủy đặt phòng
- ✅ Check-in/Check-out
- ✅ Dashboard thống kê