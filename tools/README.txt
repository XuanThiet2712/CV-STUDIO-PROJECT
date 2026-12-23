Kiểm thử cho trình thiết kế CV (chạy bằng Node.js, không cần Laravel):

  node tools/test-designer-core.js      (không cần cài gì thêm)
  npm install jsdom && node tools/test-designer-ui.js

Bài kiểm thử giao diện dựng trang từ chính file resources/views/designs/editor.blade.php,
nên mọi nút và mã #id trong đó đều được kiểm tra.

Khi sửa các mẫu khởi đầu trong designer-core.js, hãy chạy lại:
  node tools/export-preset-texts.js
để cập nhật overlay/resources/data/preset-texts.json (máy chủ dùng file này để nhận biết
thiết kế chép lại từ mẫu có sẵn). Bài kiểm thử sẽ báo lỗi nếu quên.
