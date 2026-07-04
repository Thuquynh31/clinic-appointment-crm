# 🏥 Clinic Appointment CRM

Hệ thống quản lý bệnh nhân và lịch hẹn được xây dựng bằng **PHP MVC**, sử dụng kiến trúc **Controller - Service - Repository**, hỗ trợ xác thực người dùng, quản lý bệnh nhân, lịch hẹn, tìm kiếm, sắp xếp, phân trang và các tính năng bảo mật cơ bản.

---

# Chức năng

## Đăng nhập

- Đăng nhập
- Đăng xuất
- Quản lý Session
- Tự động hết hạn phiên sau 15 phút không hoạt động

## Quản lý bệnh nhân

- Thêm bệnh nhân
- Sửa bệnh nhân
- Xóa bệnh nhân
- Tìm kiếm
- Sắp xếp
- Phân trang
- Kiểm tra Email trùng

## Quản lý lịch hẹn

- Thêm lịch hẹn
- Sửa lịch hẹn
- Xóa lịch hẹn
- Tìm kiếm
- Sắp xếp
- Phân trang
- Kiểm tra mã lịch hẹn trùng

## Dashboard

- Tổng số bệnh nhân
- Tổng số lịch hẹn
- Thống kê trạng thái lịch hẹn

## Health Check

- Kiểm tra kết nối Database
- Trả về JSON trạng thái hệ thống

---

# Bảo mật

- Prepared Statement (PDO)
- Chống SQL Injection
- Chống XSS bằng hàm `h()` và `e()`
- CSRF Token cho tất cả form POST
- Honeypot chống Spam
- Session Timeout
- Trang lỗi 404, 405 và 500

---

# Yêu cầu

- PHP 8 trở lên
- Composer
- MySQL hoặc MariaDB
- XAMPP (hoặc tương đương)

---

# Cài đặt

Clone project

```bash
git clone https://github.com/<username>/clinic-appointment-crm.git
```

Di chuyển vào thư mục project

```bash
cd clinic-appointment-crm
```

Cài đặt Composer

```bash
composer install
```

---

# Tạo Database

Tạo database

```sql
CREATE DATABASE clinic_appointment_crm_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Import file

```
clinic_appointment_crm_db.sql
```

Cấu hình kết nối tại

```
config/database.php
```

Ví dụ

```php
return [
    'host' => '127.0.0.1',
    'database' => 'clinic_appointment_crm_db',
    'username' => 'root',
    'password' => '',
];
```

---

# Chạy chương trình

```bash
php -S localhost:8000 -t public
```

Mở trình duyệt

```
http://localhost:8000
```

---

# Tài khoản demo

```
Email:
admin@example.com

Password:
123456

---

# Danh sách Route

| Method | Route | Chức năng |
|---------|-------|-----------|
| GET | / | Trang chủ |
| GET | /login | Trang đăng nhập |
| POST | /login | Xử lý đăng nhập |
| POST | /logout | Đăng xuất |
| GET | /dashboard | Dashboard |
| GET | /patients | Danh sách bệnh nhân |
| GET | /patients/create | Form thêm bệnh nhân |
| POST | /patients/store | Lưu bệnh nhân |
| GET | /patients/edit?id={id} | Form sửa bệnh nhân |
| POST | /patients/update | Cập nhật bệnh nhân |
| POST | /patients/delete | Xóa bệnh nhân |
| GET | /appointments | Danh sách lịch hẹn |
| GET | /appointments/create | Form thêm lịch hẹn |
| POST | /appointments/store | Lưu lịch hẹn |
| GET | /appointments/edit?id={id} | Form sửa lịch hẹn |
| POST | /appointments/update | Cập nhật lịch hẹn |
| POST | /appointments/delete | Xóa lịch hẹn |
| GET | /health | Kiểm tra trạng thái hệ thống |

---

# Seed dữ liệu

Để tạo dữ liệu mẫu phục vụ kiểm thử:

```bash
php seed_data.php
```

Sau khi chạy sẽ tạo khoảng **200 bệnh nhân** và **200 lịch hẹn** để kiểm thử Search, Pagination và Index.

---

## 📸 Giao diện hệ thống

### 🔐 Đăng nhập

![Login](screenshots/login.png)

### 📊 Dashboard

![Dashboard](screenshots/dashboard.png)

### 👤 Quản lý bệnh nhân

![Patients](screenshots/patients.png)

### 📅 Quản lý lịch hẹn

![Appointments](screenshots/appointments.png)

# Công nghệ sử dụng

- PHP 8
- MySQL
- PDO
- Composer
- MVC
- Repository Pattern
- Service Layer

---


**Thu Quỳnh**