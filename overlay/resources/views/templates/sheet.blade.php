@php
    $style = $style ?? 'classic';
    // Nhân vật giả định để minh họa. [tên, vị trí, email, kinh nghiệm 1, kinh nghiệm 2, học vấn, kỹ năng, [màu da, màu tóc, kiểu tóc]]
    $people = [
        'classic' => ['Nguyễn Minh Anh', 'Nhân viên marketing', 'minhanh@email.com', 'Công ty ABC, Marketing Executive', 'Lập kế hoạch và đo lường chiến dịch quảng cáo.', 'Đại học Kinh tế, ngành Marketing', 'Phân tích số liệu, viết nội dung, Excel', ['#F2C9A5', '#2B2D42', 'long']],
        'modern' => ['Trần Quốc Bảo', 'Lập trình viên web', 'quocbao@email.com', 'Công ty Công nghệ X, Web Developer', 'Xây dựng và bảo trì website bằng Laravel và MySQL.', 'Đại học Bách khoa, ngành Công nghệ thông tin', 'PHP, Laravel, JavaScript, Git', ['#E0AC83', '#1F1F1F', 'short']],
        'expert' => ['Lê Thu Hà', 'Kế toán trưởng', 'thuha@email.com', 'Công ty Thương mại Y, Kế toán tổng hợp', 'Lập báo cáo tài chính và kiểm soát chi phí.', 'Học viện Tài chính, ngành Kế toán', 'Báo cáo thuế, MISA, quản lý nhóm', ['#F5D3B8', '#4A3427', 'long']],
        'minimal' => ['Phạm Gia Huy', 'Thiết kế đồ họa', 'giahuy@email.com', 'Studio Z, Graphic Designer', 'Thiết kế nhận diện thương hiệu và ấn phẩm truyền thông.', 'Đại học Mỹ thuật, ngành Đồ họa', 'Figma, Illustrator, Photoshop', ['#C98F66', '#1F1F1F', 'short']],
        'sidebar' => ['Võ Ngọc Lan', 'Chuyên viên nhân sự', 'ngoclan@email.com', 'Tập đoàn K, HR Executive', 'Tuyển dụng, onboarding và quản lý hồ sơ nhân viên.', 'Đại học Lao động, ngành Quản trị nhân lực', 'Phỏng vấn, giao tiếp, Excel', ['#F2C9A5', '#6B4E3D', 'long']],
        'bold' => ['Đặng Hoàng Nam', 'Quản lý kinh doanh', 'hoangnam@email.com', 'Công ty Phân phối M, Sales Manager', 'Quản lý đội 12 người, đạt chỉ tiêu doanh số hằng quý.', 'Đại học Ngoại thương, ngành Kinh doanh', 'Đàm phán, CRM, lập kế hoạch', ['#E0AC83', '#2B2D42', 'short']],
        'elegant' => ['Bùi Thanh Thảo', 'Biên tập viên', 'thanhthao@email.com', 'Nhà xuất bản N, Biên tập viên', 'Biên tập bản thảo và phối hợp với tác giả.', 'Đại học Khoa học Xã hội và Nhân văn, ngành Văn học', 'Biên tập, hiệu đính, viết nội dung', ['#F5D3B8', '#2B2D42', 'long']],
        'timeline' => ['Hoàng Đức Minh', 'Kỹ sư dữ liệu', 'ducminh@email.com', 'Công ty Dữ liệu D, Data Engineer', 'Xây dựng quy trình xử lý dữ liệu hằng ngày.', 'Đại học Khoa học Tự nhiên, ngành Khoa học máy tính', 'Python, SQL, Airflow', ['#E8B896', '#4A3427', 'short']],
        'compact' => ['Ngô Khánh Linh', 'Kiểm thử phần mềm', 'khanhlinh@email.com', 'Công ty Phần mềm S, QA Engineer', 'Viết kịch bản kiểm thử và báo cáo lỗi cho các dự án web.', 'Đại học Công nghệ, ngành Hệ thống thông tin', 'Kiểm thử thủ công, Selenium, SQL', ['#F2C9A5', '#1F1F1F', 'long']],
    ];
    [$name, $job, $mail, $exp1, $exp2, $edu, $skills, [$skin, $hair, $cut]] = $people[$style] ?? $people['classic'];
@endphp
<div class="sheet-wrap"><div class="sheet {{ $style }}" aria-hidden="true">
    <header>
        <span class="ph"><svg viewBox="0 0 60 80" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" focusable="false">
            <rect width="60" height="80" fill="#E6EAF7"/>
            @if ($cut === 'long')<path d="M15 36c-2-15 6-26 15-26s17 11 15 26c1 9-1 17-4 22H19c-3-5-5-13-4-22z" fill="{{ $hair }}"/>@endif
            <path d="M6 80c0-18 10-26 24-26s24 8 24 26z" fill="var(--accent)"/>
            <rect x="25" y="44" width="10" height="12" rx="4" fill="{{ $skin }}"/>
            <ellipse cx="30" cy="33" rx="12" ry="14" fill="{{ $skin }}"/>
            <path d="M17 31c-1-13 7-21 14-21s14 6 13 20c-3-6-7-9-13-9s-10 3-14 10z" fill="{{ $hair }}"/>
        </svg></span>
        <b>{{ $name }}</b>{{ $job }}<small>{{ $mail }} · 0900 000 000</small>
    </header>
    <h4>Kinh nghiệm</h4><p>{{ $exp1 }}<br>{{ $exp2 }}</p>
    <h4>Học vấn</h4><p>{{ $edu }}</p>
    <h4>Kỹ năng</h4><p>{{ $skills }}</p>
</div></div>
