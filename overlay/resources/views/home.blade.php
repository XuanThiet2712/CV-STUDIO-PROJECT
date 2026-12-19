@extends('layouts.app')

@section('content')
<section class="row align-items-center g-5 pb-5">
    <div class="col-lg-6">
        <h1 class="hero-title">Chọn mẫu, điền thông tin, tải CV dạng PDF.</h1>
        <p class="lead text-secondary my-4">Dành cho sinh viên và người đi làm. Bạn xem CV thay đổi ngay khi gõ, mẫu cơ bản miễn phí.</p>
        <div class="d-flex flex-wrap align-items-center gap-4">
            <a class="btn btn-primary btn-lg" href="{{ route('cvs.create') }}">Tạo CV miễn phí</a>
            <a class="text-link" href="{{ route('templates.index') }}">Xem các mẫu</a>
        </div>
    </div>
    <div class="col-lg-6"><div class="sheet-stack">
        @include('templates.sheet', ['style' => 'classic'])
        @include('templates.sheet', ['style' => 'modern'])
    </div></div>
</section>

<section class="py-5">
    <div class="d-flex justify-content-between align-items-baseline mb-4">
        <h2 class="h4 fw-bold mb-0">Mẫu CV mới nhất</h2>
        <a class="text-link" href="{{ route('templates.index') }}">Tất cả mẫu</a>
    </div>
    @if ($templates->isEmpty())
        <p class="text-secondary">Chưa có mẫu nào.</p>
    @else
        <div class="row g-4 g-lg-5">@foreach ($templates as $template) @include('templates.card') @endforeach</div>
    @endif
</section>

<section class="py-5">
    <h2 class="h4 fw-bold mb-4">Làm CV trong ba bước</h2>
    <div class="row g-4">
        @foreach ([
            ['Chọn mẫu', 'Lọc theo danh mục, kiểu trình bày và giá. Mẫu cơ bản dùng được ngay, không cần trả phí.'],
            ['Điền thông tin', 'Nhập từng phần: cá nhân, kinh nghiệm, học vấn, kỹ năng. CV bên cạnh thay đổi theo từng chữ bạn gõ.'],
            ['Tải PDF', 'Chọn màu, phông chữ, bố cục một hoặc hai cột rồi xuất PDF để nộp.'],
        ] as $i => [$title, $text])
            <div class="col-md-4"><div class="how">
                <span class="how-num">{{ $i + 1 }}</span>
                <h3 class="h5 fw-bold">{{ $title }}</h3>
                <p class="text-secondary mb-0">{{ $text }}</p>
            </div></div>
        @endforeach
    </div>
</section>

<section class="py-5">
    <div class="row g-5 align-items-center">
        <div class="col-lg-6">
            <h2 class="h4 fw-bold">Trợ lý AI đọc CV cùng bạn</h2>
            <p class="text-secondary">Dùng trên CV đã lưu của bạn. Họ tên, email, điện thoại, địa chỉ và ảnh không được gửi đi.</p>
            <ul class="tick-list">
                <li>Viết mục tiêu nghề nghiệp</li>
                <li>Cải thiện nội dung và kiểm tra chính tả</li>
                <li>So khớp CV với mô tả công việc</li>
                <li>Gợi ý kỹ năng còn thiếu</li>
            </ul>
            <p class="small text-secondary mb-0">Kết quả chỉ để tham khảo, bạn cần tự kiểm tra trước khi dùng.</p>
        </div>
        <div class="col-lg-6">
            <div class="panel"><div class="panel-hero text-start">
                <h2 class="h4 fw-bold mb-2">Bắt đầu với mẫu miễn phí</h2>
                <p class="opacity-75">Tạo tài khoản, chọn mẫu và có bản CV đầu tiên trong vài phút.</p>
                <a class="btn btn-light" href="{{ auth()->check() ? route('cvs.create') : route('register') }}">{{ auth()->check() ? 'Tạo CV mới' : 'Đăng ký miễn phí' }}</a>
            </div></div>
        </div>
    </div>
</section>
@endsection
