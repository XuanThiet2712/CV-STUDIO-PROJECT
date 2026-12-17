# Đưa CV Studio lên mạng

Thư mục `overlay` chỉ chứa phần code của dự án. Để triển khai cần **dự án Laravel đầy đủ**, chính là thư mục `cvstudio` do `CHAY.bat` tạo ra. Chạy `build-release.bat` để đóng gói thành `cvstudio-release.zip` (không gồm `vendor` và `.env`).

## Yêu cầu hosting
- PHP 8.3 trở lên (hoặc bản mà Laravel đang dùng yêu cầu), có các extension: curl, fileinfo, mbstring, openssl, pdo_mysql, zip.
- MySQL/MariaDB, Composer, truy cập SSH. Shared hosting không có SSH sẽ rất khó, nên ưu tiên VPS.
- Tên miền và chứng chỉ HTTPS.

## Các bước
1. Tải `cvstudio-release.zip` lên server và giải nén.
2. Trỏ thư mục gốc của website (document root) vào thư mục `public`. **Không** để lộ các thư mục còn lại.
3. Tạo database và một tài khoản MySQL riêng (không dùng `root`).
4. Chạy `composer install --no-dev --optimize-autoloader`.
5. Sao chép `.env.example` thành `.env` rồi sửa:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://ten-mien-cua-ban.com
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD=...
   ```
   Thêm các khóa `MAIL_`, `GEMINI_API_KEY`, `PAYMENT_` như khi chạy trên máy.
6. Chạy:
   ```
   php artisan key:generate
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
7. Cho phép ghi vào `storage` và `bootstrap/cache` (user chạy web phải có quyền).
8. Đăng ký tài khoản trên web, rồi chạy `php artisan admin:make email_cua_ban`.

## Trước khi mở cho người dùng
- `APP_DEBUG` phải là `false`, nếu không lỗi sẽ lộ mã nguồn và cấu hình.
- Lệnh `migrate --seed` (do `CHAY.bat` dùng) tạo **dữ liệu mẫu** khi bảng còn trống. Trên server hãy tự thêm mẫu CV thật trong trang Admin, đừng chạy seed.
- **Không chạy `artisan test` trên server.**
- Đặt lịch sao lưu database hằng ngày.
- Thử gửi email quên mật khẩu và thử quét mã QR bằng app ngân hàng.
- Không đưa `.env` lên GitHub.
- Hiện chưa có chính sách bảo mật và điều khoản sử dụng. Web thu thập email, họ tên và nội dung CV, nên bạn cần bổ sung trước khi mở công khai.
