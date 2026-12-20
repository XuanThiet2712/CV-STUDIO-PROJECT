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

Lệnh `migrate` tạo sẵn 9 mẫu CV (đây là các kiểu thiết kế đi kèm web) cùng 3 danh mục. Giá của từng mẫu chỉ là ví dụ, hãy vào Admin để sửa. Dữ liệu mẫu khác (gói dịch vụ) không được nạp trên server, bạn tạo trong Admin.

Cập nhật bản mới: chạy lại `build-release.bat`, chép `cvstudio-release.zip` lên VPS rồi chạy `sudo bash update-server.sh`.

## Trước khi mở cho nhiều người

- Chính sách bảo mật và Điều khoản trong web là **bản nháp**, cần được người có chuyên môn xem lại.
- Đặt lịch sao lưu database, ví dụ `mysqldump cvstudio > backup.sql` mỗi ngày.
- Thử gửi email quên mật khẩu và thử quét mã QR trên bản chạy thật.
- Không chạy `artisan test` trên server. Không đưa `.env` lên GitHub.
- Script server chưa được thử trên một VPS thật. Lần đầu hãy dùng VPS mới và đọc kỹ thông báo lỗi.

## Tự xác nhận chuyển khoản (SePay)

Web chỉ biết ngân hàng đã nhận tiền khi có dịch vụ báo về. Web dùng SePay (sepay.vn): SePay theo dõi tài khoản ngân hàng và gọi đến địa chỉ webhook của web khi có tiền vào.

1. Đăng ký SePay, liên kết tài khoản ngân hàng nhận tiền (trùng với `PAYMENT_ACCOUNT`).
2. Trong SePay, vào Công ty, Cấu hình chung, Cấu trúc mã thanh toán và đặt tiền tố là `CVS`.
3. Tạo một chuỗi bí mật dài và ngẫu nhiên, thêm vào `.env`: `SEPAY_WEBHOOK_KEY=chuoi_bi_mat`.
4. Trong SePay, mục WebHooks, thêm webhook: URL `https://ten-mien-cua-ban.com/webhooks/sepay`, kiểu xác thực **API Key** với đúng chuỗi bí mật trên, bật "xác thực thanh toán".
5. Chuyển khoản thử một đơn nhỏ và xem **Admin, Giao dịch**.

SePay chỉ gọi được địa chỉ công khai và ổn định, nên cần chạy trên server có tên miền. Link của `CHAY-PUBLIC.bat` đổi mỗi lần chạy nên chỉ hợp để xem thử. Đơn nào không tự duyệt (thiếu tiền, sai nội dung) vẫn duyệt tay được trong Admin, Đơn hàng.

### Thử luồng tự xác nhận trên máy (không cần SePay)

Đặt một đơn có mẫu trả phí, giữ nguyên trang QR đang mở, rồi mở CMD tại thư mục `cvstudio-starter` và chạy (thay `8` bằng số sau chữ CVS của đơn):

```
cd cvstudio
..\php\php.exe artisan payment:simulate 8
```

Trang QR sẽ tự chuyển sang "Đã nhận mẫu" sau vài giây, và giao dịch hiện ở Admin, Giao dịch. Lệnh này không chạy khi `APP_ENV=production`.
