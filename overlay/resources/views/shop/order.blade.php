@extends('layouts.app')
@section('title', 'Đơn hàng '.$order->transferCode())

@section('content')
@php($paid = $order->status === 'paid')
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / <a href="{{ route('orders.index') }}">Đơn hàng</a> / {{ $order->transferCode() }}</nav>
<div class="d-flex justify-content-lg-end mb-3">@include('shop.steps', ['step' => 3])</div>
<div class="panel mx-auto" style="max-width: 760px">
    <div class="panel-hero">
        <h1 class="h2 fw-bold mb-2">{{ $paid ? ($order->total > 0 ? 'Đã nhận mẫu CV' : 'Đã nhận mẫu miễn phí') : 'Đã tạo đơn hàng' }}</h1>
        <p class="mb-0 opacity-75">{{ $paid ? 'Mẫu đã có trong tài khoản của bạn, dùng được ngay.' : (config('payment.webhook_key') ? 'Hãy chuyển khoản theo mã QR bên dưới. Trang này tự cập nhật khi hệ thống nhận được thông báo từ ngân hàng.' : 'Hãy chuyển khoản theo mã QR bên dưới. Mẫu được mở sau khi chúng tôi nhận được tiền và duyệt đơn.') }}</p>
    </div>
    <div class="panel-body">
        <div class="row g-3 mb-4">
            <div class="col-sm-4"><div class="small text-secondary">Mã đơn hàng</div><div class="fs-5 fw-bold">{{ $order->transferCode() }}</div></div>
            <div class="col-sm-4"><div class="small text-secondary">Phương thức</div><div class="fs-5 fw-bold">{{ $order->total > 0 ? 'Chuyển khoản QR' : 'Miễn phí' }}</div></div>
            <div class="col-sm-4"><div class="small text-secondary">{{ $paid ? 'Đã thanh toán' : 'Cần thanh toán' }}</div><div class="fs-5 fw-bold">{{ number_format($order->total, 0, ',', '.') }} ₫</div></div>
        </div>
        <hr>
        @foreach ($order->items as $item)
            <div class="d-flex justify-content-between align-items-center py-2">
                <a class="fw-semibold text-dark" href="{{ route('templates.show', $item->template_id) }}">{{ $item->name }}</a>
                <span class="chip {{ $paid ? 'ok' : 'wait' }}">{{ $paid ? 'Đã sở hữu' : 'Chờ thanh toán' }}</span>
            </div>
        @endforeach
        @unless ($paid)
            <hr>
            @if ($order->qrUrl())
                <div class="text-center">
                    <img src="{{ $order->qrUrl() }}" alt="Mã QR chuyển khoản đơn {{ $order->transferCode() }}" class="img-fluid" style="max-width: 260px">
                    <p class="mb-0">Chuyển đúng số tiền, nội dung <strong>{{ $order->transferCode() }}</strong>.</p>
                </div>
            @else
                <p class="text-secondary">Chưa cấu hình tài khoản nhận tiền. Hãy liên hệ quản trị viên.</p>
            @endif
        @endunless
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            @if ($paid)<a class="btn btn-primary" href="{{ route('cvs.create') }}">Tạo CV</a>@endif
            <a class="btn btn-outline-primary" href="{{ route('orders.index') }}">Xem tất cả đơn hàng</a>
            <a class="btn btn-outline-primary" href="{{ route('templates.index') }}">Tiếp tục xem mẫu</a>
            @unless ($paid)
                <form method="post" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Hủy đơn này?')">@csrf @method('DELETE')<button class="btn btn-link text-danger">Hủy đơn</button></form>
            @endunless
        </div>
    </div>
</div>
@unless ($paid)
@php($statusUrl = route('orders.status', $order))
<script>
(() => {
    const url = @json($statusUrl);
    const timer = setInterval(async () => {
        if (document.hidden) return;
        try {
            const res = await fetch(url, { headers: { Accept: 'application/json' } });
            if (res.ok && (await res.json()).status === 'paid') { clearInterval(timer); location.reload(); }
        } catch (e) { /* mất mạng tạm thời, thử lại lần sau */ }
    }, 5000);
})();
</script>
@endunless
@endsection
