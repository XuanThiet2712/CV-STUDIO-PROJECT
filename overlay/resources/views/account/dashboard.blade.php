@extends('layouts.workspace')
@section('title', 'Trang cá nhân - CV Studio')

@section('workspace')
<h1 class="fw-bold mb-1">Xin chào, {{ auth()->user()->name }}</h1>
<p class="text-secondary mb-5">Tham gia từ {{ auth()->user()->created_at->format('d/m/Y') }}</p>

@if ($pendingOrders)
    <p class="mb-5">Bạn có {{ $pendingOrders }} đơn đang chờ xác nhận thanh toán. <a class="text-link" href="{{ route('orders.index') }}">Xem đơn hàng</a></p>
@endif

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-baseline mb-3">
        <h2 class="h5 fw-bold mb-0">CV gần đây</h2>
        <a class="text-link" href="{{ route('cvs.index') }}">Tất cả CV</a>
    </div>
    @forelse ($cvs as $cv)
        <div class="card py-3 flex-row justify-content-between align-items-center gap-3">
            <div><strong>{{ $cv->title }}</strong><div class="small text-secondary">Sửa lúc {{ $cv->updated_at->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</div></div>
            <a class="btn btn-outline-primary btn-sm" href="{{ route('cvs.edit', $cv) }}">Sửa</a>
        </div>
    @empty
        <p class="text-secondary">Bạn chưa có CV nào. Tạo bản đầu tiên chỉ mất vài phút.</p>
        <a class="btn btn-primary" href="{{ route('cvs.create') }}">Tạo CV đầu tiên</a>
    @endforelse
</section>

<section>
    <h2 class="h5 fw-bold mb-3">Truy cập nhanh</h2>
    <div class="d-flex flex-wrap gap-4">
        @foreach (['orders.index' => 'Đơn hàng và mẫu đã mua', 'favorites.index' => 'Mẫu yêu thích', 'profile' => 'Hồ sơ và mật khẩu'] as $route => $label)
            <a class="text-link" href="{{ route($route) }}">{{ $label }}</a>
        @endforeach
    </div>
</section>
@endsection
