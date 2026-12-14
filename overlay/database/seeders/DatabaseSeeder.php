<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Template;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Dữ liệu mẫu, chỉ thêm khi bảng còn trống
        if (! Template::exists()) foreach ([
            ['Cơ bản', 'Một cột, rõ ràng, hợp với sinh viên.', 0],
            ['Hiện đại', 'Hai cột, làm nổi bật kỹ năng và dự án.', 49000],
            ['Chuyên gia', 'Tập trung vào kinh nghiệm và thành tích.', 79000],
        ] as [$name, $description, $price]) {
            Template::updateOrCreate(compact('name'), compact('description', 'price'));
        }

        if (! Plan::exists()) foreach ([
            ['Miễn phí', 0, ['Xem các mẫu CV', 'Dùng mẫu miễn phí']],
            ['Pro (dự kiến)', 99000, ['Toàn bộ mẫu Premium', 'Trợ lý AI viết CV']],
        ] as [$name, $price, $features]) {
            Plan::updateOrCreate(compact('name'), compact('price', 'features'));
        }
    }
}
