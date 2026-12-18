# Cho người khác truy cập CV Studio

Có hai cách. Chọn theo mục đích.

## Cách 1: Mở thử từ máy của bạn (miễn phí, để demo)

1. Chạy `CHAY.bat` ít nhất một lần cho web chạy bình thường.
2. Bật MySQL trong XAMPP, rồi bấm đúp **`CHAY-PUBLIC.bat`**.
3. Trong cửa sổ hiện ra, tìm dòng có chữ `trycloudflare.com`. Đó là link công khai, gửi cho người khác.
4. Đóng cửa sổ để ngừng chia sẻ.

Lưu ý:
- Máy bạn phải **bật và có mạng** suốt thời gian chia sẻ.
- Link **đổi mới mỗi lần chạy**, không dùng làm địa chỉ chính thức.
- Ai có link đều vào được web, kể cả trang đăng ký. Đừng dùng mật khẩu yếu cho tài khoản Admin.
- Khi chạy chế độ này, `APP_DEBUG` được tắt. Chạy lại `CHAY.bat` sẽ trở về chế độ thường trên máy.

## Cách 2: Đưa lên server (VPS) có tên miền riêng

Cần: một VPS Ubuntu 24.04 (tối thiểu 1 GB RAM, nên 2 GB), một tên miền đã trỏ bản ghi **A** về IP của VPS.

1. Trên máy bạn, chạy `build-release.bat` để tạo `cvstudio-release.zip`.
2. Chép lên VPS (qua SCP hoặc WinSCP) vào cùng một thư mục: `cvstudio-release.zip`, `deploy/setup-server.sh`, `deploy/update-server.sh`.
3. SSH vào VPS và chạy:
   ```
   sudo bash setup-server.sh ten-mien-cua-ban.com email@cua-ban.com
   ```
   Script cài Nginx, PHP, MariaDB, tạo database với mật khẩu ngẫu nhiên, cấu hình `.env` ở chế độ production, lấy chứng chỉ HTTPS miễn phí (Let's Encrypt) và bật tường lửa cho SSH và web.
4. Mở `https://ten-mien-cua-ban.com`, đăng ký tài khoản, rồi trên VPS chạy:
   ```
   cd /var/www/cvstudio && sudo php artisan admin:make email_cua_ban@example.com
   ```
5. Mở `/var/www/cvstudio/.env` để điền `MAIL_`, `GEMINI_API_KEY`, `PAYMENT_`, `LEGAL_`, sau đó chạy `sudo php artisan config:cache`.

Server không nạp dữ liệu mẫu. Vào Admin để tạo danh mục, mẫu CV và gói dịch vụ thật.

Cập nhật bản mới: chạy lại `build-release.bat`, chép `cvstudio-release.zip` lên VPS rồi chạy `sudo bash update-server.sh`.

## Trước khi mở cho nhiều người

- Chính sách bảo mật và Điều khoản trong web là **bản nháp**, cần được người có chuyên môn xem lại.
- Đặt lịch sao lưu database, ví dụ `mysqldump cvstudio > backup.sql` mỗi ngày.
- Thử gửi email quên mật khẩu và thử quét mã QR trên bản chạy thật.
- Không chạy `artisan test` trên server. Không đưa `.env` lên GitHub.
- Script server chưa được thử trên một VPS thật. Lần đầu hãy dùng VPS mới và đọc kỹ thông báo lỗi.
