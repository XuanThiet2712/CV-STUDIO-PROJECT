@extends('layouts.app')
@section('title', 'Trang cá nhân - CV Studio')

@section('content')
<h1 class="h3 fw-bold">Xin chào, {{ auth()->user()->name }}</h1>
<p class="text-secondary mb-4">Tham gia từ {{ auth()->user()->created_at->format('d/m/Y') }}</p>
<div class="row g-4">
    @foreach (['cvs.index' => ['CV của tôi', 'Tạo, sửa và xuất PDF.'], 'orders.index' => ['Đơn hàng', 'Lịch sử mua và mẫu đã sở hữu.'], 'favorites.index' => ['Yêu thích', 'Các mẫu bạn đã lưu lại.'], 'profile' => ['Hồ sơ', 'Cập nhật thông tin và mật khẩu.'], 'templates.index' => ['Mẫu CV', 'Khám phá kho mẫu.']] as $route => [$title, $text])
        <div class="col-md-6"><a class="card p-4 text-decoration-none lift" href="{{ route($route) }}">
            <h2 class="h5">{{ $title }}</h2><p class="text-secondary mb-0">{{ $text }}</p>
        </a></div>
    @endforeach
</div>
@endsection
