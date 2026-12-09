# Hệ thống Quản lý Sinh viên

Ứng dụng web quản lý danh sách sinh viên viết bằng **PHP (PDO)** và **MySQL**, hỗ trợ đầy đủ các chức năng thêm, xem, tìm kiếm, sửa và xóa sinh viên với giao diện responsive đơn giản, rõ ràng.

## Chức năng chính

- **Danh sách sinh viên & phân trang:** Hiển thị thông tin mã sinh viên, họ tên, email, lớp, ngày sinh theo thứ tự mã sinh viên (`ma_sv`) tăng dần, phân trang phía server (`LIMIT`/`OFFSET`, mặc định 10 bản ghi/trang) với thanh trang rút gọn (`1 ... 4 5 6 ... N`) để xử lý bảng dữ liệu lớn mượt mà.
- **Thêm sinh viên mới:** Nhập trực tiếp trên trang chính (`index.php`), có kiểm tra dữ liệu đầu vào:
  - Bắt buộc nhập đủ 5 trường (`Mã sinh viên`, `Họ tên`, `Email`, `Lớp`, `Ngày sinh`).
  - Kiểm tra giới hạn độ dài ký tự theo cấu trúc bảng CSDL.
  - Kiểm tra định dạng email và ngày sinh hợp lệ (`YYYY-MM-DD`, từ `1900-01-01` đến hiện tại, không nhận ngày ở tương lai).
  - Xử lý thông báo lỗi rõ ràng nếu trùng `ma_sv`.
- **Tìm kiếm sinh viên:** Tìm theo mã sinh viên hoặc họ tên, có nút **Đặt lại** khi đang lọc.
- **Sửa thông tin sinh viên:** Chỉnh sửa thông tin qua trang `sua.php?ma_sv=...`, hỗ trợ cập nhật cả mã sinh viên và kiểm tra trùng mã.
- **Xóa sinh viên:** Có hộp thoại xác nhận trước khi xóa và hiển thị thông báo kết quả sau khi thực hiện.

## Công nghệ sử dụng

- **Backend:** PHP (khuyên dùng PHP 8.x) với PDO & Prepared Statements
- **Cơ sở dữ liệu:** MySQL 8.x (`utf8mb4`)
- **Frontend:** HTML5, CSS3 (Grid, Flexbox, Responsive)

## Cấu trúc thư mục

```text
quan-ly-sinh-vien/
├── config/
│   └── db.php          # Kết nối MySQL bằng PDO
├── css/
│   └── style.css       # CSS giao diện form, bảng, nút bấm và thông báo
├── database.sql        # Script tạo CSDL, bảng sinh_vien và dữ liệu mẫu
├── index.php           # Trang chính: thêm, danh sách, tìm kiếm, xóa sinh viên
├── sua.php             # Trang cập nhật thông tin sinh viên
└── README.md           # Tài liệu hướng dẫn dự án
```

## Cấu trúc bảng `sinh_vien`

| Cột | Kiểu dữ liệu | Ghi chú |
| --- | --- | --- |
| `id` | `int` | Khóa chính, tự tăng (`AUTO_INCREMENT`) |
| `ma_sv` | `varchar(20)` | Mã sinh viên, không rỗng, duy nhất (`UNIQUE`) |
| `ho_ten` | `varchar(100)` | Họ và tên sinh viên, không rỗng |
| `email` | `varchar(100)` | Địa chỉ email, không rỗng |
| `lop` | `varchar(50)` | Tên lớp, không rỗng |
| `ngay_sinh` | `date` | Ngày sinh (cho phép `NULL` trong CSDL, bắt buộc trên form) |
| `ngay_tao` | `timestamp` | Thời gian tạo bản ghi (`CURRENT_TIMESTAMP`) |

## Hướng dẫn cài đặt và chạy (Laragon)

1. Đặt thư mục dự án vào đường dẫn `www` của Laragon (ví dụ: `D:\laragon\www\quan-ly-sinh-vien`).
2. Mở **Laragon** và nhấn **Start All** để khởi động **Apache** và **MySQL**.
3. Tạo cơ sở dữ liệu bằng cách import file `database.sql` (qua HeidiSQL, phpMyAdmin hoặc MySQL CLI). File này sẽ tự tạo database `quan_ly_sinh_vien`, bảng `sinh_vien` và 2 bản ghi mẫu.
4. Kiểm tra lại thông số kết nối trong `config/db.php` nếu máy bạn có đặt mật khẩu cho MySQL:
   ```php
   $host = 'localhost';
   $dbname = 'quan_ly_sinh_vien';
   $username = 'root';
   $password = '';
   ```
5. Mở trình duyệt và truy cập:
   - `http://localhost/quan-ly-sinh-vien/`
   - Hoặc `http://quan-ly-sinh-vien.test/` (nếu bật Auto virtual hosts của Laragon).
