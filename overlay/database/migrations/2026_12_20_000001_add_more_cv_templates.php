<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // [tên, mô tả, giá (₫), kiểu trình bày, danh mục]. Giá chỉ là ví dụ, Admin có thể sửa.
    private array $templates = [
        ['Cơ bản', 'Một cột, rõ ràng, hợp với sinh viên.', 0, 'classic', 'Sinh viên'],
        ['Tối giản', 'Nhiều khoảng trắng, đường kẻ mảnh. Dễ đọc, không rối mắt.', 0, 'minimal', 'Sinh viên'],
        ['Hiện đại', 'Dải màu ở đầu trang, làm nổi bật kỹ năng và dự án.', 49000, 'modern', 'Công nghệ'],
        ['Dòng thời gian', 'Các mốc kinh nghiệm nối nhau bằng một đường dọc, dễ theo dõi quá trình làm việc.', 49000, 'timeline', 'Công nghệ'],
        ['Gọn gàng', 'Chữ nhỏ, khoảng cách chặt, chứa được nhiều nội dung trong một trang.', 39000, 'compact', 'Công nghệ'],
        ['Thanh bên', 'Cột màu bên trái cho ảnh và thông tin liên hệ, nội dung chính bên phải.', 59000, 'sidebar', 'Kinh doanh'],
        ['Nổi bật', 'Khối tiêu đề đậm màu, tạo ấn tượng ngay từ đầu trang.', 59000, 'bold', 'Kinh doanh'],
        ['Chuyên gia', 'Tiêu đề căn giữa, tập trung vào kinh nghiệm và thành tích.', 79000, 'expert', 'Kinh doanh'],
        ['Thanh lịch', 'Tiêu đề căn giữa, chữ in hoa giãn nhẹ, cho hồ sơ trang trọng.', 69000, 'elegant', 'Kinh doanh'],
    ];

    public function up(): void
    {
        $now = now();

        foreach (['Sinh viên', 'Công nghệ', 'Kinh doanh'] as $name) {
            if (! DB::table('categories')->where('name', $name)->exists()) {
                DB::table('categories')->insert(['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
            }
        }

        foreach ($this->templates as [$name, $description, $price, $style, $category]) {
            if (DB::table('templates')->where('name', $name)->exists()) {
                continue;
            }

            DB::table('templates')->insert([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'style' => $style,
                'category_id' => DB::table('categories')->where('name', $category)->value('id'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // Không xóa dữ liệu: mẫu có thể đã có đơn hàng
    }
};
